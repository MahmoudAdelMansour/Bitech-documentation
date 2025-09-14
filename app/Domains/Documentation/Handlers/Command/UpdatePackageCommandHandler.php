<?php

namespace App\Domains\Documentation\Handlers\Command;


use App\Domains\Documentation\Commands\UpdatePackageCommand;
use App\Domains\Documentation\Repositories\Contracts\PackageRepositoryInterface;

class UpdatePackageCommandHandler
{
    protected PackageRepositoryInterface $repository;

    public function __construct(PackageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handle(UpdatePackageCommand $command)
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
