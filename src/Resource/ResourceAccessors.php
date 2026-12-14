<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

/**
 * Points d'entrée de la façade {@see \Noneo\Sdk\PocketID\PocketID}, un par section de l'API.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
trait ResourceAccessors
{
    public function apiKeys(): ApiKeys
    {
        return new ApiKeys($this->connector);
    }

    public function apis(): Apis
    {
        return new Apis($this->connector);
    }

    public function applicationAssets(): ApplicationAssets
    {
        return new ApplicationAssets($this->connector);
    }

    public function applicationConfiguration(): ApplicationConfiguration
    {
        return new ApplicationConfiguration($this->connector);
    }

    public function auditLogs(): AuditLogs
    {
        return new AuditLogs($this->connector);
    }

    public function claimMappingPolicies(): ClaimMappingPolicies
    {
        return new ClaimMappingPolicies($this->connector);
    }

    public function clients(): Clients
    {
        return new Clients($this->connector);
    }

    public function customClaims(): CustomClaims
    {
        return new CustomClaims($this->connector);
    }

    public function customScopes(): CustomScopes
    {
        return new CustomScopes($this->connector);
    }

    public function instance(): Instance
    {
        return new Instance($this->connector);
    }

    public function me(): Me
    {
        return new Me($this->connector);
    }

    public function scim(): Scim
    {
        return new Scim($this->connector);
    }

    public function sessions(): Sessions
    {
        return new Sessions($this->connector);
    }

    public function signupTokens(): SignupTokens
    {
        return new SignupTokens($this->connector);
    }

    public function userGroups(): UserGroups
    {
        return new UserGroups($this->connector);
    }

    public function users(): Users
    {
        return new Users($this->connector);
    }

    public function wellKnown(): WellKnown
    {
        return new WellKnown($this->connector);
    }
}
