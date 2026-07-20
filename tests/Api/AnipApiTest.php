<?php

declare(strict_types=1);

namespace App\Tests\Api;

use App\Entity\Anip;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;

final class AnipApiTest extends ApiTestCase
{
    protected function loadFixtures(EntityManagerInterface $entityManager): void
    {
        $entityManager->persist(new Anip('1234567890123456', 'AHOUANVOEBLA', 'Jean', '0199999999'));
        $entityManager->persist(new Anip('9876543210987654', 'KOUASSI', 'Paul', '0155555555'));
        $entityManager->flush();
    }

    public function testFindValidNpi(): void
    {
        $this->client->request('GET', '/api/v1/anip/1234567890123456');

        self::assertResponseStatusCodeSame(200);

        $payload = $this->decodeJsonResponse();

        self::assertTrue($payload['success']);
        self::assertSame('1234567890123456', $payload['data']['npi']);
        self::assertSame('AHOUANVOEBLA', $payload['data']['nom']);
        self::assertSame('Jean', $payload['data']['prenom']);
        self::assertSame('0199999999', $payload['data']['telephone']);
    }

    public function testFindUnknownNpi(): void
    {
        $this->client->request('GET', '/api/v1/anip/0000000000000000');

        self::assertResponseStatusCodeSame(404);

        $payload = $this->decodeJsonResponse();

        self::assertFalse($payload['success']);
        self::assertSame(404, $payload['error']['code']);
        self::assertSame('NPI introuvable', $payload['error']['message']);
    }

    #[DataProvider('invalidNpiProvider')]
    public function testInvalidNpiValidation(string $npi): void
    {
        $this->client->request('GET', '/api/v1/anip/'.$npi);

        self::assertResponseStatusCodeSame(400);

        $payload = $this->decodeJsonResponse();

        self::assertFalse($payload['success']);
        self::assertSame(400, $payload['error']['code']);
        self::assertSame('Format NPI invalide', $payload['error']['message']);
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function invalidNpiProvider(): iterable
    {
        yield 'too_short' => ['123'];
        yield 'too_long' => ['12345678901234567'];
        yield 'non_numeric' => ['123456789012345A'];
    }
}
