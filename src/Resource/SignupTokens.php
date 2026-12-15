<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\SignupTokenDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\SignupTokens\CreateSignupToken;
use Noneo\Sdk\PocketID\Requests\SignupTokens\DeleteSignupToken;
use Noneo\Sdk\PocketID\Requests\SignupTokens\ListSignupTokens;

/**
 * Section « SignupTokens » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class SignupTokens
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List signup tokens.
     *
     * `GET /api/admin/signup-tokens`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param int|null    $paginationPage  Page number for pagination
     * @param int|null    $paginationLimit Number of items per page
     * @param string|null $sortColumn      Column to sort by (valeurs : createdAt, expiresAt, usageCount, usageLimit)
     * @param string|null $sortDirection   Sort direction (valeurs : asc, desc)
     *
     * @return Page<SignupTokenDto>
     */
    public function listSignupTokens(
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
    ): Page {
        $response = $this->connector->send(new ListSignupTokens(
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
        ));

        return ResponseDecoder::page($response, SignupTokenDto::fromArray(...));
    }

    /**
     * Create signup token.
     *
     * `POST /api/admin/signup-tokens`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|float            $ttl          A duration such as 15m or 24h, or a number of seconds
     * @param list<string>|Clear|null $userGroupIds
     */
    public function createSignupToken(
        string|float $ttl,
        int $usageLimit,
        ?string $email = null,
        array|Clear|null $userGroupIds = null,
    ): SignupTokenDto {
        $response = $this->connector->send(new CreateSignupToken(
            ttl: $ttl,
            usageLimit: $usageLimit,
            email: $email,
            userGroupIds: $userGroupIds,
        ));

        return SignupTokenDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete signup token.
     *
     * `DELETE /api/admin/signup-tokens/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Token ID
     */
    public function deleteSignupToken(string $id): void
    {
        $this->connector->send(new DeleteSignupToken(id: $id));
    }
}
