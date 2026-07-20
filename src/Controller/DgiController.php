<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\DgiService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/v1/dgi')]
#[OA\Tag(name: 'DGI')]
final class DgiController extends AbstractController
{
    public function __construct(
        private readonly DgiService $dgiService,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('/{ifu}', name: 'api_v1_dgi_show', methods: ['GET'])]
    #[OA\Get(
        path: '/api/v1/dgi/{ifu}',
        summary: 'Rechercher une entreprise par IFU',
        description: 'Retourne les informations DGI associées à un Identifiant Fiscal Unique (IFU).',
        parameters: [
            new OA\Parameter(
                name: 'ifu',
                description: 'Identifiant Fiscal Unique (13 chiffres)',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', example: '1234567890123', pattern: '^\d{13}$'),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Entreprise trouvée',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'ifu', type: 'string', example: '1234567890123'),
                                new OA\Property(property: 'raisonSociale', type: 'string', example: 'SOCIETE ABC SARL'),
                            ],
                            type: 'object',
                        ),
                    ],
                    type: 'object',
                ),
            ),
            new OA\Response(
                response: 400,
                description: 'Format IFU invalide',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'error',
                            properties: [
                                new OA\Property(property: 'code', type: 'integer', example: 400),
                                new OA\Property(property: 'message', type: 'string', example: 'Format IFU invalide'),
                            ],
                            type: 'object',
                        ),
                    ],
                    type: 'object',
                ),
            ),
            new OA\Response(
                response: 404,
                description: 'IFU introuvable',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(
                            property: 'error',
                            properties: [
                                new OA\Property(property: 'code', type: 'integer', example: 404),
                                new OA\Property(property: 'message', type: 'string', example: 'IFU introuvable'),
                            ],
                            type: 'object',
                        ),
                    ],
                    type: 'object',
                ),
            ),
        ],
    )]
    public function show(string $ifu): JsonResponse
    {
        $payload = $this->dgiService->findByIfu($ifu);

        return JsonResponse::fromJsonString(
            $this->serializer->serialize($payload, 'json'),
            Response::HTTP_OK,
        );
    }
}
