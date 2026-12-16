<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\Image;
use Biigle\Video;

class FileCount extends Recorder
{
    public function record(): array
    {
        return ['file_count' => Image::count() + Video::count()];
    }
}
