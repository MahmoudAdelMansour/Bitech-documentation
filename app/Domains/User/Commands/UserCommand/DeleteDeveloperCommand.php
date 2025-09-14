<?php


namespace App\Domains\User\Commands\UserCommand;

class DeleteDeveloperCommand
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}

