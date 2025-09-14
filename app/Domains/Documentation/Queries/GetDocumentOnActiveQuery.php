<?php

namespace App\Domains\Documentation\Queries;

use App\Domains\Documentation\Models\Document;

class GetDocumentOnActiveQuery
{
    public string $status;

    public function __construct(string $status = 'active')
    {
        $this->status = $status;
    }
}
