<?php

namespace App\Domains\User\Commands\UserCommand;

class CreateDeveloperCommand
{
    public string $name;
    public string $email;
    public string $password;
    public int $package_id;
    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->email = $data['email'];
        $this->password = $data['password'];
        $this->package_id = $data['package_id'];
    }
}
