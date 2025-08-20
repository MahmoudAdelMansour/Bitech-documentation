<?php

namespace App\Domains\Documentation\Handlers\Query;

use App\Domains\Documentation\Queries\GetAllDocumentationQuery;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;

class GetAllDocumentationQueryHandler
{
    protected DocumentationRepositoryInterface $repository;

    public function __construct(DocumentationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetAllDocumentationQuery $query)
    {
        return $this->repository->find($query->id);
    }
}
