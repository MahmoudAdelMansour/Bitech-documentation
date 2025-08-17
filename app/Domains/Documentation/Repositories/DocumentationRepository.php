<?php

namespace App\Domains\Documentation\Repositories;

use App\Domains\Documentation\Models\Documentation;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;
use App\Domains\Shared\Repositories\BaseRepository;

class DocumentationRepository extends BaseRepository implements DocumentationRepositoryInterface
{
    public function __construct(Documentation $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->first();
    }
}
