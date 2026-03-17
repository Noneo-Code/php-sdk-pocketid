<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\AuditLogs;

class DtoAuditLog
{
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $event,
        public string $ipAddress,
        public string $country,
        public string $city,
        public string $device,
        public string $userID,
        public string $username,
        public array $data,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            createdAt: $data['createdAt'],
            event: $data['event'],
            ipAddress: $data['ipAddress'],
            country: $data['country'],
            city: $data['city'],
            device: $data['device'],
            userID: $data['userID'],
            username: $data['username'],
            data: $data['data'] ?? [],
        );
    }
}
