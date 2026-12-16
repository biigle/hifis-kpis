<?php

namespace Biigle\Tests\Modules\HifisKpis\Jobs;

use Biigle\Modules\HifisKpis\Jobs\RecordKpis;
use Biigle\Modules\HifisKpis\Recorders\Recorder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use TestCase;

class RecordKpisTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        TestRecorder::$value = 1;
        Config::set('hifis_kpis.recorders', [TestRecorder::class]);
    }

    public function testHandle()
    {
        Carbon::setTestNow(Carbon::parse('2026-12-16 00:00:03', 'UTC'));
        (new RecordKpis)->handle();

        $row = DB::table('hifis_kpis')->first();
        $this->assertSame('2026-12-16 00:00:03', $row->date);
        $this->assertSame('test', $row->type);
        $this->assertEquals(1, $row->value);
    }

    public function testHandleStoresUtc()
    {
        Carbon::setTestNow(Carbon::parse('2026-12-16 00:05:00', 'Europe/Berlin'));
        (new RecordKpis)->handle();

        $this->assertSame('2026-12-15 23:05:00', DB::table('hifis_kpis')->first()->date);
    }

    public function testHandleMultipleRuns()
    {
        Carbon::setTestNow(Carbon::parse('2026-12-16 00:00:03', 'UTC'));
        (new RecordKpis)->handle();
        Carbon::setTestNow(Carbon::parse('2026-12-16 12:00:00', 'UTC'));
        TestRecorder::$value = 2;
        (new RecordKpis)->handle();

        $values = DB::table('hifis_kpis')->orderBy('date')->pluck('value')->all();
        $this->assertEquals([1, 2], $values);
    }

    public function testHandleMultipleValues()
    {
        Config::set('hifis_kpis.recorders', [TestRecorder::class, TestMultiRecorder::class]);
        (new RecordKpis)->handle();

        $values = DB::table('hifis_kpis')->orderBy('type')->pluck('value', 'type')->all();
        $this->assertEquals(['a' => 2, 'b' => 3, 'test' => 1], $values);
        $this->assertSame(1, DB::table('hifis_kpis')->distinct()->count('date'));
    }

    public function testHandleNoRecorders()
    {
        Config::set('hifis_kpis.recorders', []);
        (new RecordKpis)->handle();
        $this->assertSame(0, DB::table('hifis_kpis')->count());
    }
}

class TestRecorder extends Recorder
{
    public static $value = 1;

    public function record(): array
    {
        return ['test' => static::$value];
    }
}

class TestMultiRecorder extends Recorder
{
    public function record(): array
    {
        return ['a' => 2, 'b' => 3];
    }
}
