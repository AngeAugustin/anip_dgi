<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\TerminateEvent;
use Symfony\Component\HttpKernel\KernelEvents;

readonly class ApiRequestLoggerSubscriber implements EventSubscriberInterface
{
    private const REQUEST_START_ATTRIBUTE = '_api_request_started_at';

    public function __construct(
        private LoggerInterface $apiLogger,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 100],
            KernelEvents::TERMINATE => ['onKernelTerminate', -100],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        if (!str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }

        $request->attributes->set(self::REQUEST_START_ATTRIBUTE, hrtime(true));
    }

    public function onKernelTerminate(TerminateEvent $event): void
    {
        $request = $event->getRequest();

        if (!str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }

        $startedAt = $request->attributes->get(self::REQUEST_START_ATTRIBUTE);
        $durationMs = is_int($startedAt)
            ? round((hrtime(true) - $startedAt) / 1_000_000, 2)
            : null;

        $this->apiLogger->info('API request', [
            'date' => (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format(\DateTimeInterface::ATOM),
            'ip' => $request->getClientIp(),
            'method' => $request->getMethod(),
            'uri' => $request->getRequestUri(),
            'execution_time_ms' => $durationMs,
            'http_code' => $event->getResponse()->getStatusCode(),
            'exception' => $request->attributes->get('_api_exception'),
        ]);
    }
}
