<?php

namespace App\Domains\Documentation\Handlers\Query;

use App\Domains\Documentation\Queries\GetPackageByIdQuery;
use App\Domains\Documentation\Repositories\Contracts\PackageRepositoryInterface;

class GetPackageByIdQueryHandler
{
    protected PackageRepositoryInterface $repository;

    public function __construct(PackageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetPackageByIdQuery $query)
    {
        return $this->repository->find($query->id);
    }
}
