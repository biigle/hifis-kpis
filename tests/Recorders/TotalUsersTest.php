<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\TotalUsers;
use Biigle\Tests\UserTest;
use TestCase;

class TotalUsersTest extends TestCase
{
    public function testGetType()
    {
        $this->assertSame('total_users', (new TotalUsers)->getType());
    }

    public function testGetValue()
    {
        UserTest::create();
        UserTest::create();

        $this->assertSame(2.0, (new TotalUsers)->getValue());
    }
}
