<?php

namespace App\Domains\User\Repositories\Contracts;

use App\Domains\Shared\Repositories\Contracts\BaseRepositoryInterface;

interface PermissionRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email);
}
