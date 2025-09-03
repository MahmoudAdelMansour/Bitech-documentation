<?php

namespace App\Domains\User\Commands\AccessControl;

class DeletePermissionCommand
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
