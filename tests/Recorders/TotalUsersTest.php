<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\TotalUsers;
use Biigle\Tests\UserTest;
use TestCase;

class TotalUsersTest extends TestCase
{
    public function testRecord()
    {
        UserTest::create();
        UserTest::create();

        $this->assertEquals(['total_users' => 2], (new TotalUsers)->record());
    }
}
