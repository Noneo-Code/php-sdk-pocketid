<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\UserGroups\ListUserGroups;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class UserGroups extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function listUserGroups(?string $search = null): Response
    {
        return $this->connector->send(new ListUserGroups($search));
    }
}
