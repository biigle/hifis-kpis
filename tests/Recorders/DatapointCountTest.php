<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\DatapointCount;
use Biigle\Tests\ImageAnnotationLabelTest;
use Biigle\Tests\VideoAnnotationLabelTest;
use TestCase;

class DatapointCountTest extends TestCase
{
    public function testRecord()
    {
        ImageAnnotationLabelTest::create();
        ImageAnnotationLabelTest::create();
        VideoAnnotationLabelTest::create();

        $this->assertEquals(['datapoint_count' => 3], (new DatapointCount)->record());
    }
}
