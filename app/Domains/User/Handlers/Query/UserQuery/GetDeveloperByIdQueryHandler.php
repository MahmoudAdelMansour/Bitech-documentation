<?php

namespace App\Domains\User\Handlers\Query\UserQuery;

use App\Domains\User\Models\Developer;
use App\Domains\User\Models\User;
use App\Domains\User\Queries\UserQuery\GetDeveloperByIdQuery;

class GetDeveloperByIdQueryHandler
{
    public function handle(GetDeveloperByIdQuery $query)
    {
        return Developer::findOrFail($query->id);
    }
}

