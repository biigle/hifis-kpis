<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\ActiveUsers30d;
use Biigle\Tests\UserTest;
use Carbon\Carbon;
use TestCase;

class ActiveUsers30dTest extends TestCase
{
    public function testGetType()
    {
        $this->assertSame('active_users_30d', (new ActiveUsers30d)->getType());
    }

    public function testGetValue()
    {
        Carbon::setTestNow(now()->startOfSecond());
        UserTest::create(['login_at' => null]);
        UserTest::create(['login_at' => now()->subDays(30)->subSecond()]);
        UserTest::create(['login_at' => now()->subDays(30)]);
        UserTest::create(['login_at' => now()->subDay()]);

        $this->assertSame(2.0, (new ActiveUsers30d)->getValue());
    }
}
