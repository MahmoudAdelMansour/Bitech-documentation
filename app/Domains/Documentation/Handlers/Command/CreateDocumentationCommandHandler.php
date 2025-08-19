<?php

namespace App\Domains\Documentation\Handlers\Command;

use App\Domains\Documentation\Commands\CreateDocumentationCommand;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;

class CreateDocumentationCommandHandler
{
    protected DocumentationRepositoryInterface $repository;

    public function __construct(DocumentationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(CreateDocumentationCommand $command)
    {
        return $this->repository->create([
            //
        ]);
    }
}
