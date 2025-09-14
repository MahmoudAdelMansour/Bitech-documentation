<?php

namespace App\Domains\User\Handlers\Query\UserQuery;

use App\Domains\User\Queries\UserQuery\GetAllDeveloperQuery;
use App\Domains\User\Repositories\Contracts\DeveloperRepositoryInterface;

class GetAllDeveloperQueryHandler
{
    protected DeveloperRepositoryInterface $repository;

    public function __construct(DeveloperRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetAllDeveloperQuery $query)
    {
        return $this->repository->all();
    }
}
