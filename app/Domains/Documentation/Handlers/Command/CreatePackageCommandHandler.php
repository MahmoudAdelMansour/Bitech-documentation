<?php

namespace App\Domains\Documentation\Handlers\Command;


use App\Domains\Documentation\Commands\CreatePackageCommand;
use App\Domains\Documentation\Repositories\Contracts\PackageRepositoryInterface;
use App\Domains\Documentation\Repositories\PackageRepository;

class CreatePackageCommandHandler
{
    protected PackageRepositoryInterface $repository;

    public function __construct(PackageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(CreatePackageCommand $command)
    {
        return $this->repository->create([
            'name' => $command->name,
            'description' => $command->description,
            'slug' => $command->slug,
            'limited' => $command->limited,
            'is_active' => $command->is_active,
            'price' => $command->price,
        ]);
    }
}
