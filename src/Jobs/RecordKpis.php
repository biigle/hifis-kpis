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

        $rows = [];
        foreach (config('hifis_kpis.recorders', []) as $class) {
            /** @var Recorder $recorder */
            $recorder = app($class);

            foreach ($recorder->record() as $type => $value) {
                $rows[] = [
                    'date' => $date,
                    'type' => $type,
                    'value' => $value,
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('hifis_kpis')->insert($rows);
        }
    }
}
