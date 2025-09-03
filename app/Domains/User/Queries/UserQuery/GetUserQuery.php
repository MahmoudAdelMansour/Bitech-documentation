<?php

namespace App\Domains\User\Queries\UserQuery;

class GetUserQuery
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
