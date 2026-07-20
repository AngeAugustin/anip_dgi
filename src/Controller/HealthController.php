<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\HealthService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/v1')]
#[OA\Tag(name: 'Health')]
final class HealthController extends AbstractController
{
    public function __construct(
        private readonly HealthService $healthService,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('/health', name: 'api_v1_health', methods: ['GET'])]
    #[OA\Get(
        path: '/api/v1/health',
        summary: 'Vérifier l\'état de l\'API',
        description: 'Retourne le statut de l\'application et de la connexion PostgreSQL.',
        responses: [
            new OA\Response(
                response: 200,
                description: 'État de santé de l\'API',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'UP'),
                        new OA\Property(property: 'database', type: 'string', example: 'OK'),
                        new OA\Property(property: 'timestamp', type: 'string', format: 'date-time', example: '2026-07-20T12:00:00+00:00'),
                    ],
                    type: 'object',
                ),
            ),
        ],
    )]
    public function check(): JsonResponse
    {
        $payload = $this->healthService->check();
        $statusCode = 'UP' === $payload->status ? Response::HTTP_OK : Response::HTTP_SERVICE_UNAVAILABLE;

        return JsonResponse::fromJsonString(
            $this->serializer->serialize($payload, 'json'),
            $statusCode,
        );
    }
}
