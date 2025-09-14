<?php

namespace App\Domains\Documentation\Commands;

class DeletePackageCommand
{
    public int $id;
    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
