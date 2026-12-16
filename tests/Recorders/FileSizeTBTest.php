<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\FileSizeTB;
use Biigle\Tests\ImageTest;
use Biigle\Tests\VideoTest;
use TestCase;

class FileSizeTBTest extends TestCase
{
    public function testRecord()
    {
        ImageTest::create(['attrs' => ['size' => 1_000_000_000_000]]);
        ImageTest::create(['attrs' => ['size' => 250_000_000_000]]);
        ImageTest::create(['attrs' => []]);
        VideoTest::create(['attrs' => ['size' => 500_000_000_000]]);
        VideoTest::create(['attrs' => ['size' => 400_000_000]]);

        $this->assertEquals(
            ['file_size_tb' => 1.75],
            (new FileSizeTB)->record()
        );
    }

    public function testRecordEmpty()
    {
        $this->assertEquals(['file_size_tb' => 0], (new FileSizeTB)->record());
    }
}
