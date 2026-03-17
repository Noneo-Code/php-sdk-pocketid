<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\AppConfig\ListAllAppConfig;
use Noneo\Sdk\PocketID\Requests\AppConfig\ListAppConfig;
use Noneo\Sdk\PocketID\Requests\AppConfig\SyncLdap;
use Noneo\Sdk\PocketID\Requests\AppConfig\TestEmail;
use Noneo\Sdk\PocketID\Requests\AppConfig\UpdateAppConfig;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class AppConfig extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function list(): Response
    {
        return $this->connector->send(new ListAppConfig());
    }

    public function listAll(): Response
    {
        return $this->connector->send(new ListAllAppConfig());
    }

    public function update(array $config): Response
    {
        return $this->connector->send(new UpdateAppConfig($config));
    }

    public function testEmail(string $email): Response
    {
        return $this->connector->send(new TestEmail($email));
    }

    public function syncLdap(): Response
    {
        return $this->connector->send(new SyncLdap());
    }
}
