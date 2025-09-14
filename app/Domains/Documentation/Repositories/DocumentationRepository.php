<?php

namespace App\Domains\Documentation\Repositories;

use App\Domains\Documentation\Models\Document;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;
use App\Domains\Shared\Repositories\Contracts\BaseRepository;

class DocumentationRepository extends BaseRepository implements DocumentationRepositoryInterface
{
    public function __construct(Document $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function getByStatus(string $status)
    {
        return $this->model->where('status', $status)->get();
    }
}
