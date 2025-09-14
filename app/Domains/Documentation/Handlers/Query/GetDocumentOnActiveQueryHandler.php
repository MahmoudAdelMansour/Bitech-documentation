<?php

namespace App\Domains\Documentation\Handlers\Query;

use App\Domains\Documentation\Queries\GetAllDocumentationQuery;
use App\Domains\Documentation\Queries\GetDocumentOnActiveQuery;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;

class GetDocumentOnActiveQueryHandler
{
    protected DocumentationRepositoryInterface $repository;

    public function __construct(DocumentationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }


    public function handle(GetDocumentOnActiveQuery $query)
    {
        return $this->repository->getByStatus($query->status);
    }
}
