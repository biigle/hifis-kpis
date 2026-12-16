<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\UserCount;
use Biigle\Tests\UserTest;
use TestCase;

class UserCountTest extends TestCase
{
    public function testRecord()
    {
        UserTest::create();
        UserTest::create();

        $this->assertEquals(['user_count' => 2], (new UserCount)->record());
    }
}
