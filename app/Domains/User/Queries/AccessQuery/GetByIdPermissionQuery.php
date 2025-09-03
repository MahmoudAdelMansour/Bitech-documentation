<?php

namespace App\Domains\User\Queries\AccessQuery;

class GetByIdPermissionQuery
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
