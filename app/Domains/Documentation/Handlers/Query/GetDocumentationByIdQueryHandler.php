<?php

namespace App\Domains\Documentation\Handlers\Query;

use App\Domains\Documentation\Models\Document;
use App\Domains\Documentation\Queries\GetDocumentationByIdQuery;


class GetDocumentationByIdQueryHandler
{
    public function handle(GetDocumentationByIdQuery $query)
    {
        return Document::findOrFail($query->id);
    }
}
