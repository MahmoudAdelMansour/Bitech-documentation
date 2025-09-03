<?php

namespace App\CQRS;

class CommandBus
{
    public function dispatch($command)
    {
        $handlerClass = str_replace('Commands', 'Handlers\Command', get_class($command) . 'Handler');
        $handler = app($handlerClass);
        return $handler->handle($command);
    }
}
