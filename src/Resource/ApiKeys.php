<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\ApiKeys\CreateApiKey;
use Noneo\Sdk\PocketID\Requests\ApiKeys\ListApiKeys;
use Noneo\Sdk\PocketID\Requests\ApiKeys\RenewApiKey;
use Noneo\Sdk\PocketID\Requests\ApiKeys\RevokeApiKey;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class ApiKeys extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function list(): Response
    {
        return $this->connector->send(new ListApiKeys());
    }

    public function create(string $name, string $expiresAt, ?string $description = null): Response
    {
        return $this->connector->send(new CreateApiKey($name, $description, $expiresAt));
    }

    public function renew(string $apiKeyId, string $expiresAt): Response
    {
        return $this->connector->send(new RenewApiKey($apiKeyId, $expiresAt));
    }

    public function revoke(string $apiKeyId): Response
    {
        return $this->connector->send(new RevokeApiKey($apiKeyId));
    }
}
