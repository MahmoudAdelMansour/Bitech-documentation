<?php

namespace App\Domains\User\Commands\AccessControl;

class UpdatePermissionCommand
{
    public int $id;
    public array $data;
    public function __construct(int $id,array $data)
    {
        $this->id = $id;
        $this->data = $data;
    }
}
