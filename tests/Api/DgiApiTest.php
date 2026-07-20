<?php

declare(strict_types=1);

namespace App\Tests\Api;

use App\Entity\Dgi;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;

final class DgiApiTest extends ApiTestCase
{
    protected function loadFixtures(EntityManagerInterface $entityManager): void
    {
        $entityManager->persist(new Dgi('1234567890123', 'SOCIETE ABC SARL'));
        $entityManager->persist(new Dgi('9876543210987', 'ETS DUP'));
        $entityManager->flush();
    }

    public function testFindValidIfu(): void
    {
        $this->client->request('GET', '/api/v1/dgi/1234567890123');

        self::assertResponseStatusCodeSame(200);

        $payload = $this->decodeJsonResponse();

        self::assertTrue($payload['success']);
        self::assertSame('1234567890123', $payload['data']['ifu']);
        self::assertSame('SOCIETE ABC SARL', $payload['data']['raisonSociale']);
    }

    public function testFindUnknownIfu(): void
    {
        $this->client->request('GET', '/api/v1/dgi/0000000000000');

        self::assertResponseStatusCodeSame(404);

        $payload = $this->decodeJsonResponse();

        self::assertFalse($payload['success']);
        self::assertSame(404, $payload['error']['code']);
        self::assertSame('IFU introuvable', $payload['error']['message']);
    }

    #[DataProvider('invalidIfuProvider')]
    public function testInvalidIfuValidation(string $ifu): void
    {
        $this->client->request('GET', '/api/v1/dgi/'.$ifu);

        self::assertResponseStatusCodeSame(400);

        $payload = $this->decodeJsonResponse();

        self::assertFalse($payload['success']);
        self::assertSame(400, $payload['error']['code']);
        self::assertSame('Format IFU invalide', $payload['error']['message']);
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function invalidIfuProvider(): iterable
    {
        yield 'too_short' => ['123'];
        yield 'too_long' => ['12345678901234'];
        yield 'non_numeric' => ['123456789012A'];
    }
}
