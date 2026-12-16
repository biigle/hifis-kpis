<?php

use Biigle\Modules\HifisKpis\Http\Middleware\EnsureTokenIsValid;

$router->get('api/v1/hifis-kpis', [
    'uses' => 'KpisController@index',
    'middleware' => ['throttle:api', EnsureTokenIsValid::class],
]);
