<?php

namespace App\Domains\User\Queries\UserQuery;

class GetUserByIdQuery
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
