<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\AnipService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/v1/anip')]
#[OA\Tag(name: 'ANIP')]
final class AnipController extends AbstractController
{
    public function __construct(
        private readonly AnipService $anipService,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('/{npi}', name: 'api_v1_anip_show', methods: ['GET'])]
    #[OA\Get(
        path: '/api/v1/anip/{npi}',
        summary: 'Rechercher une personne par NPI',
        description: 'Retourne les informations ANIP associées à un Numéro Personnel d\'Identification (NPI).',
        parameters: [
            new OA\Parameter(
                name: 'npi',
                description: 'Numéro Personnel d\'Identification (16 chiffres)',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', example: '1234567890123456', pattern: '^\d{16}$'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Personne trouvée',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'npi', type: 'string', example: '1234567890123456'),
                                new OA\Property(property: 'nom', type: 'string', example: 'AHOUANVOEBLA'),
                                new OA\Property(property: 'prenom', type: 'string', example: 'Jean'),
                                new OA\Property(property: 'telephone', type: 'string', example: '0199999999'),
                            ],
                            type: 'object',
                        ),
                    ],
                    type: 'object',
                ),
            ),
            new OA\Response(
                response: 400,
                description: 'Format NPI invalide',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'error',
                            properties: [
                                new OA\Property(property: 'code', type: 'integer', example: 400),
                                new OA\Property(property: 'message', type: 'string', example: 'Format NPI invalide'),
                            ],
                            type: 'object',
                        ),
                    ],
                    type: 'object',
                ),
            ),
            new OA\Response(
                response: 404,
                description: 'NPI introuvable',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'error',
                            properties: [
                                new OA\Property(property: 'code', type: 'integer', example: 404),
                                new OA\Property(property: 'message', type: 'string', example: 'NPI introuvable'),
                            ],
                            type: 'object',
                        ),
                    ],
                    type: 'object',
                ),
            ),
        ],
    )]
    public function show(string $npi): JsonResponse
    {
        $payload = $this->anipService->findByNpi($npi);

        return JsonResponse::fromJsonString(
            $this->serializer->serialize($payload, 'json'),
            Response::HTTP_OK,
        );
    }
}
