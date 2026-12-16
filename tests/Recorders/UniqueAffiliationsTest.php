<?php

namespace Biigle\Tests\Modules\HifisKpis\Recorders;

use Biigle\Modules\HifisKpis\Recorders\UniqueAffiliations;
use Biigle\Tests\UserTest;
use TestCase;

class UniqueAffiliationsTest extends TestCase
{
    public function testRecord()
    {
        UserTest::create(['affiliation' => 'GEOMAR']);
        UserTest::create(['affiliation' => ' geomar ']);
        UserTest::create(['affiliation' => 'Uni Bielefeld']);
        UserTest::create(['affiliation' => null]);
        UserTest::create(['affiliation' => '']);
        UserTest::create(['affiliation' => '  ']);

        $this->assertEquals(
            ['unique_affiliations' => 3],
            (new UniqueAffiliations)->record()
        );
    }

    public function testRecordNull()
    {
        UserTest::create(['affiliation' => null]);

        $this->assertEquals(
            ['unique_affiliations' => 1],
            (new UniqueAffiliations)->record()
        );
    }
}
