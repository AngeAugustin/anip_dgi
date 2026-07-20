<?php

declare(strict_types=1);

namespace App\Tests\Api;

use Doctrine\ORM\EntityManagerInterface;

final class HealthApiTest extends ApiTestCase
{
    protected function loadFixtures(EntityManagerInterface $entityManager): void
    {
    }

    public function testHealthEndpoint(): void
    {
        $this->client->request('GET', '/api/v1/health');

        self::assertResponseStatusCodeSame(200);

        $payload = $this->decodeJsonResponse();

        self::assertSame('UP', $payload['status']);
        self::assertSame('OK', $payload['database']);
        self::assertArrayHasKey('timestamp', $payload);
        self::assertNotEmpty($payload['timestamp']);
    }
}
