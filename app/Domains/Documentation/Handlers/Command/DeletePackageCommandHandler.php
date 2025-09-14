<?php

namespace App\Domains\Documentation\Handlers\Command;

use App\Domains\Documentation\Commands\DeletePackageCommand;
use App\Domains\Documentation\Repositories\Contracts\PackageRepositoryInterface;

class DeletePackageCommandHandler
{
    protected PackageRepositoryInterface $packageRepository;

    public function __construct(PackageRepositoryInterface $packageRepository)
    {
        $this->packageRepository = $packageRepository;
    }
    public function handle(DeletePackageCommand $command)
    {
        return $this->packageRepository->delete($command->id);
    }
}
