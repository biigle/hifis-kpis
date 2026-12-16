<?php

use Biigle\Modules\HifisKpis\Recorders\ActiveUsers30d;
use Biigle\Modules\HifisKpis\Recorders\TotalUsers;

return [
    /*
    | Static token that must be sent as bearer token to access the KPI API endpoint.
    */
    'token' => env('HIFIS_KPIS_TOKEN'),

    /*
    | Recorder classes that are executed daily. Each must extend
    | Biigle\Modules\HifisKpis\Recorders\Recorder and have a unique type.
    */
    'recorders' => [
        TotalUsers::class,
        ActiveUsers30d::class,
    ],
];
