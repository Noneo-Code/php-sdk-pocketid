<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\CustomClaims\GetCustomClaimSuggestions;
use Noneo\Sdk\PocketID\Requests\CustomClaims\UpdateCustomClaimsForUserGroup;
use Noneo\Sdk\PocketID\Requests\Users\UpdateCustomClaim;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class CustomClaims extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function getSuggestions(): Response
    {
        return $this->connector->send(new GetCustomClaimSuggestions());
    }

    public function updateForUser(string $userId, array $customClaims): Response
    {
        return $this->connector->send(new UpdateCustomClaim($userId, $customClaims));
    }

    public function updateForUserGroup(string $userGroupId, array $customClaims): Response
    {
        return $this->connector->send(new UpdateCustomClaimsForUserGroup($userGroupId, $customClaims));
    }
}
