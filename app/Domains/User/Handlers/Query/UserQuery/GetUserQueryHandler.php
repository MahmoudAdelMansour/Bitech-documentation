<?php

namespace App\Domains\User\Handlers\Query\UserQuery;

use App\Domains\User\Queries\UserQuery\GetUserQuery;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;

class GetUserQueryHandler
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetUserQuery $query)
    {
        return $this->repository->find($query->id);
    }
}
