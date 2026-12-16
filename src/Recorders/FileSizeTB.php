<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\Image;
use Biigle\Video;
use Illuminate\Support\Facades\DB;

class FileSizeTB extends Recorder
{
    /**
     * Bytes per TB (SI).
     */
    const TB = 1_000_000_000_000;

    public function record(): array
    {
        // Files without a size attribute are ignored by SUM.
        $expression = DB::raw("(attrs->>'size')::bigint");
        $bytes = (int) Image::sum($expression) + (int) Video::sum($expression);

        // Round to GB precision to keep the CSV readable.
        return ['file_size_tb' => round($bytes / self::TB, 3)];
    }
}
