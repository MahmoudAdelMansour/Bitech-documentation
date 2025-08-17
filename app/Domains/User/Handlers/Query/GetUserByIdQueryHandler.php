<?php

namespace App\Domains\User\Handlers\Query;

use App\Domains\User\Queries\GetUserByIdQuery;
use App\Domains\User\Models\User;

class GetUserByIdQueryHandler
{
    public function handle(GetUserByIdQuery $query)
    {
        return User::findOrFail($query->id);
    }
}
