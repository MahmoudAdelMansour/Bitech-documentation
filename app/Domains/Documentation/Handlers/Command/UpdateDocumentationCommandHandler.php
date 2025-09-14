<?php

namespace App\Domains\Documentation\Handlers\Command;


use App\Domains\Documentation\Commands\UpdateDocumentationCommand;
use App\Domains\Documentation\Repositories\Contracts\DocumentationRepositoryInterface;

class UpdateDocumentationCommandHandler
{

    protected DocumentationRepositoryInterface $repository;

    public function __construct(DocumentationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(UpdateDocumentationCommand $command)
    {
        return $this->repository->update($command->id, [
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
