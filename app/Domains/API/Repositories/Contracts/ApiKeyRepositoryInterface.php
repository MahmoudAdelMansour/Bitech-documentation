<?php

namespace App\Domains\API\Repositories\Contracts;

use App\Domains\Shared\Repositories\Contracts\BaseRepositoryInterface;

interface ApiKeyRepositoryInterface extends BaseRepositoryInterface
{
    public function findByKey(string $key);
    public function revokeKey(string $key);
}
