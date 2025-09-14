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
            'title' => $command->title,
            'description' => $command->description,
            'example_request' => $command->example_request,
            'example_resource' => $command->example_resource,
            'type' => $command->type,
            'header' => $command->header,
            'base_url' => $command->base_url,
            'status' => $command->status,
        ]);
    }

}
