<?php

namespace App\Domains\User\Handlers\Query\UserQuery;

use App\Domains\User\Models\User;
use App\Domains\User\Queries\UserQuery\GetUserByIdQuery;

class GetUserByIdQueryHandler
{
    public function handle(GetUserByIdQuery $query)
    {
        return User::findOrFail($query->id);
    }
}
