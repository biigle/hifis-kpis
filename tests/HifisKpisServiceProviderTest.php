<?php

namespace Biigle\Tests\Modules\HifisKpis;

use Biigle\Modules\HifisKpis\HifisKpisServiceProvider;
use TestCase;

class HifisKpisServiceProviderTest extends TestCase
{
    public function testServiceProvider()
    {
        $this->assertTrue(class_exists(HifisKpisServiceProvider::class));
    }
}
