<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ClientCredentialsDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ClientCredentialsDto
{
    /**
     * @param list<ClientFederatedIdentityDto>|null $federatedIdentities
     * @param list<ClientSecretDto>|null            $secrets
     * @param array<array-key, mixed>               $raw                 corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?array $federatedIdentities = null,
        #[\SensitiveParameter] public ?array $secrets = null,
        public array $raw = [],
    ) {
    }

    /**
     * Toute valeur absente ou d'un type inattendu devient `null` ; elle reste
     * lisible dans `raw`.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            federatedIdentities: Cast::objects($data['federatedIdentities'] ?? null, ClientFederatedIdentityDto::fromArray(...)),
            secrets: Cast::objects($data['secrets'] ?? null, ClientSecretDto::fromArray(...)),
            raw: $data,
        );
    }
}
