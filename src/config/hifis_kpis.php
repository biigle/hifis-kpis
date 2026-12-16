<?php

use Biigle\Modules\HifisKpis\Recorders\ActiveUsers30d;
use Biigle\Modules\HifisKpis\Recorders\ActiveUsersByAffiliation365d;
use Biigle\Modules\HifisKpis\Recorders\DatapointCount;
use Biigle\Modules\HifisKpis\Recorders\FileCount;
use Biigle\Modules\HifisKpis\Recorders\FileSizeTB;
use Biigle\Modules\HifisKpis\Recorders\UniqueAffiliations;
use Biigle\Modules\HifisKpis\Recorders\UserCount;

return [
    /*
    | Static token that must be sent as bearer token to access the KPI API endpoint.
    */
    'token' => env('HIFIS_KPIS_TOKEN'),

    /*
    | Recorder classes that are executed daily. Each must extend
    | Biigle\Modules\HifisKpis\Recorders\Recorder. The types of all recorded values
    | must be unique.
    */
    'recorders' => [
        UserCount::class,
        ActiveUsers30d::class,
        ActiveUsersByAffiliation365d::class,
        UniqueAffiliations::class,
        FileSizeTB::class,
        FileCount::class,
        DatapointCount::class,
    ],
];
