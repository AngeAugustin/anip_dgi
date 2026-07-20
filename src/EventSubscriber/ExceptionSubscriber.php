<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Exception\ApiException;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

readonly class ExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface $logger,
        private bool $debug,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => ['onKernelException', 10],
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();

        if ($throwable instanceof ApiException) {
            $statusCode = $throwable->getStatusCode();
            $message = $throwable->getMessage();
        } elseif ($throwable instanceof HttpExceptionInterface) {
            $statusCode = $throwable->getStatusCode();
            $message = $throwable->getMessage() !== ''
                ? $throwable->getMessage()
                : Response::$statusTexts[$statusCode] ?? 'Erreur HTTP';
        } else {
            $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;
            $message = $this->debug
                ? $throwable->getMessage()
                : 'Une erreur interne est survenue';
        }

        $event->getRequest()->attributes->set('_api_exception', sprintf(
            '%s: %s',
            $throwable::class,
            $throwable->getMessage(),
        ));

        $this->logger->error('API exception', [
            'code' => $statusCode,
            'message' => $throwable->getMessage(),
            'exception' => $throwable::class,
        ]);

        $event->setResponse(new JsonResponse([
            'success' => false,
            'error' => [
                'code' => $statusCode,
                'message' => $message,
            ],
        ], $statusCode));
    }
}
