<?php

namespace App\Domains\User\Handlers\Query\UserQuery;

use App\Domains\User\Queries\UserQuery\GetAllUsersQuery;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;

class GetAllUsersQueryHandler
{
    protected UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetAllUsersQuery $query)
    {
        return $this->repository->all();
    }
}
