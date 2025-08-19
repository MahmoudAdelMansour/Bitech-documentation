<?php

namespace App\Domains\User\Queries;

class GetUserQuery
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
