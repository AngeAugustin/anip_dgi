<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\HealthResponseDTO;
use Doctrine\DBAL\Connection;
use Throwable;

readonly class HealthService
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    public function check(): HealthResponseDTO
    {
        $databaseStatus = $this->checkDatabase();

        return new HealthResponseDTO(
            status: 'OK' === $databaseStatus ? 'UP' : 'DOWN',
            database: $databaseStatus,
            timestamp: (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format(\DateTimeInterface::ATOM),
        );
    }

    private function checkDatabase(): string
    {
        try {
            $this->connection->executeQuery('SELECT 1');

            return 'OK';
        } catch (Throwable) {
            return 'KO';
        }
    }
}
