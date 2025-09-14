<?php

namespace App\Domains\Documentation\Handlers\Query;


use App\Domains\Documentation\Queries\GetAllPackageQuery;
use App\Domains\Documentation\Repositories\Contracts\PackageRepositoryInterface;

class GetAllPackageQueryHandler
{
    private PackageRepositoryInterface $repository;
    public function __construct(PackageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetAllPackageQuery $query)
    {
        return $this->repository->all();
    }
}
