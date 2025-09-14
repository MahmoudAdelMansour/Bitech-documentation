<?php

namespace App\Domains\User\Repositories\Contracts;

use App\Domains\Shared\Repositories\Contracts\BaseRepositoryInterface;

interface DeveloperRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email);
}
