<?php

namespace App\Domains\Documentation\Repositories\Contracts;

use App\Domains\Shared\Repositories\Contracts\BaseRepositoryInterface;

interface DocumentationRepositoryInterface extends BaseRepositoryInterface
{
    public function findBySlug(string $slug);
    public function getByStatus(string $status);
}
