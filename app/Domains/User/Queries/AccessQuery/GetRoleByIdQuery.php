<?php

namespace App\Domains\User\Queries\AccessQuery;

class GetRoleByIdQuery
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
