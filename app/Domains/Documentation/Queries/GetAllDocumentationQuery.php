<?php

namespace App\Domains\Documentation\Queries;

class GetAllDocumentationQuery
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}
