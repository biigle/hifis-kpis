<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\ImageAnnotationLabel;
use Biigle\VideoAnnotationLabel;

class DatapointCount extends Recorder
{
    public function record(): array
    {
        $count = ImageAnnotationLabel::count() + VideoAnnotationLabel::count();

        return ['datapoint_count' => $count];
    }
}
