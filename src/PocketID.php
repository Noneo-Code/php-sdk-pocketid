<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID;

use Noneo\Sdk\PocketID\Resource\ApiKeys;
use Noneo\Sdk\PocketID\Resource\AppConfig;
use Noneo\Sdk\PocketID\Resource\AuditLogs;
use Noneo\Sdk\PocketID\Resource\CustomClaims;
use Noneo\Sdk\PocketID\Resource\OidcClients;
use Noneo\Sdk\PocketID\Resource\UserGroups;
use Noneo\Sdk\PocketID\Resource\Users;
use Saloon\Http\Auth\HeaderAuthenticator;
use Saloon\Http\Connector;

class PocketID extends Connector
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
    ) {
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function users(): Users
    {
        return new Users($this);
    }

    public function userGroups(): UserGroups
    {
        return new UserGroups($this);
    }

    public function oidcClients(): OidcClients
    {
        return new OidcClients($this);
    }

    public function appConfig(): AppConfig
    {
        return new AppConfig($this);
    }

    public function auditLogs(): AuditLogs
    {
        return new AuditLogs($this);
    }

    public function customClaims(): CustomClaims
    {
        return new CustomClaims($this);
    }

    public function apiKeys(): ApiKeys
    {
        return new ApiKeys($this);
    }

    protected function defaultAuth(): HeaderAuthenticator
    {
        return new HeaderAuthenticator($this->token, 'X-API-KEY');
    }
}
