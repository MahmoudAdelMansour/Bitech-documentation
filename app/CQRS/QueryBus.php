<?php

namespace App\CQRS;

class QueryBus
{
    public function dispatch($query)
    {
        $handlerClass = str_replace('Queries', 'Handlers\Query', get_class($query). 'Handler');
        $handler = app($handlerClass);
        return $handler->handle($query);
    }
}
