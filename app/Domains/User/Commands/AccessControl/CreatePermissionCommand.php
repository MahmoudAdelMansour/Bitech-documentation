<?php

namespace App\Domains\User\Commands\AccessControl;

class CreatePermissionCommand
{
    public string $name;
    public string $guard_name;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->guard_name = $data['guard_name'] ?? 'web';
    }
}
