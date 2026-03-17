<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\CustomClaims;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetCustomClaimSuggestions extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/custom-claims/suggestions';
    }
}
