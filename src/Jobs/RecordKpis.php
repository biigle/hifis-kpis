<?php

namespace Biigle\Modules\HifisKpis\Jobs;

use Biigle\Jobs\Job;
use Biigle\Modules\HifisKpis\Recorders\Recorder;
use Illuminate\Support\Facades\DB;

class RecordKpis extends Job
{
    public function handle(): void
    {
        // All values of one run share the same timestamp so they end up in the same
        // CSV row.
        $date = now()->utc()->toDateTimeString();

        $rows = array_map(function (string $class) use ($date) {
            /** @var Recorder $recorder */
            $recorder = app($class);

            return [
                'date' => $date,
                'type' => $recorder->getType(),
                'value' => $recorder->getValue(),
            ];
        }, config('hifis_kpis.recorders', []));

        if (!empty($rows)) {
            DB::table('hifis_kpis')->insert($rows);
        }
    }
}
