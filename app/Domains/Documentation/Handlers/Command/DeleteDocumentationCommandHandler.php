<?php

namespace App\Domains\Documentation\Handlers\Command;

use App\Domains\Documentation\Commands\DeleteDocumentationCommand;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;
use App\Domains\Documentation\Repositories\DocumentationRepository;

class DeleteDocumentationCommandHandler
{
    protected DocumentationRepositoryInterface $repository;

    public function __construct(DocumentationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(DeleteDocumentationCommand $command)
    {
        return $this->repository->delete($command->id);
    }
}
