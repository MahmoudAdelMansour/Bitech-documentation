<?php

namespace App\Domains\Documentation\Repositories;


use App\Domains\Documentation\Models\Package;
use App\Domains\Documentation\Repositories\Contracts\PackageRepositoryInterface;
use App\Domains\Shared\Repositories\Contracts\BaseRepository;


class PackageRepository extends BaseRepository implements PackageRepositoryInterface
{

    public function __construct(Package $model)
    {
        parent::__construct($model);
    }

}
