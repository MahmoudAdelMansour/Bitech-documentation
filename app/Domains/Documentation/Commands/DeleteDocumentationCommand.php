<?php

namespace App\Domains\Documentation\Commands;

class DeleteDocumentationCommand
{
    public int $id;
    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
