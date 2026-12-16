<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\FileCount;
use Biigle\Tests\ImageTest;
use Biigle\Tests\VideoTest;
use TestCase;

class FileCountTest extends TestCase
{
    public function testRecord()
    {
        ImageTest::create();
        ImageTest::create();
        VideoTest::create();

        $this->assertEquals(['file_count' => 3], (new FileCount)->record());
    }
}
