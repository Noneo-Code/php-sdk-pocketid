<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Support;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Comme une requête générée pour un endpoint public : `SECURITY` vide.
 */
final class GetPublicPing extends Request
{
    /**
     * @var list<string>
     */
    public const array SECURITY = [];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/public-ping';
    }
}
