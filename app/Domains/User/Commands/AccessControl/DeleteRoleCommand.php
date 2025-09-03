<?php

namespace App\Domains\User\Commands\AccessControl;

class DeleteRoleCommand
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}

