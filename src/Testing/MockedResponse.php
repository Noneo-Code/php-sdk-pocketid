<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Testing;

/**
 * Réponse simulée, dans le vocabulaire du SDK : le consommateur ne touche
 * jamais `Saloon\Http\Faking\MockResponse`.
 */
final readonly class MockedResponse
{
    /**
     * @param array<array-key, mixed>|string $body              JSON à encoder, ou corps brut
     * @param string|null                    $connectionFailure message d'une panne réseau simulée : aucune réponse n'est alors rendue
     */
    public function __construct(
        public int $status,
        public array|string $body,
        public ?string $connectionFailure = null,
    ) {
    }
}
