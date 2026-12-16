<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\ActiveUsersByAffiliation365d;
use Biigle\Tests\UserTest;
use Carbon\Carbon;
use TestCase;

class ActiveUsersByAffiliation365dTest extends TestCase
{
    public function testRecord()
    {
        Carbon::setTestNow(now()->startOfSecond());
        $active = now()->subDays(365);
        UserTest::create(['affiliation' => 'GEOMAR', 'login_at' => $active]);
        UserTest::create(['affiliation' => ' geomar ', 'login_at' => $active]);
        UserTest::create(['affiliation' => 'Hereon', 'login_at' => $active]);
        UserTest::create(['affiliation' => 'Uni Bielefeld', 'login_at' => $active]);
        UserTest::create(['affiliation' => null, 'login_at' => $active]);
        UserTest::create(['affiliation' => '', 'login_at' => $active]);
        UserTest::create(['affiliation' => '  ', 'login_at' => $active]);
        // Not active.
        UserTest::create(['affiliation' => 'GEOMAR', 'login_at' => now()->subDays(365)->subSecond()]);
        UserTest::create(['affiliation' => 'GEOMAR', 'login_at' => null]);

        $values = (new ActiveUsersByAffiliation365d)->record();

        $this->assertCount(19, $values);
        $this->assertSame(2, $values['active_users_365d_geomar']);
        $this->assertSame(1, $values['active_users_365d_hereon']);
        $this->assertSame(0, $values['active_users_365d_desy']);
        $this->assertSame(4, $values['active_users_365d_external']);
    }
}
