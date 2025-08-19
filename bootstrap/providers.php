<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Domains\Documentation\Providers\DocumentationServiceProvider::class,
    App\Domains\API\Providers\ApiKeyServiceProvider::class,
    App\Domains\User\Providers\UserServiceProvider::class,
    App\Providers\CQRSServiceProvider::class,
];
