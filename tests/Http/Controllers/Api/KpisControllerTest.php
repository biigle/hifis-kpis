<?php

namespace Biigle\Tests\Modules\HifisKpis\Http\Controllers\Api;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use TestCase;

class KpisControllerTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        Config::set('hifis_kpis.token', 'test-token');
    }

    public function testIndex()
    {
        DB::table('hifis_kpis')->insert([
            ['date' => '2026-12-13 00:00:01', 'type' => 'a', 'value' => 1],
            ['date' => '2026-12-14 00:00:01', 'type' => 'b', 'value' => 2.5],
            ['date' => '2026-12-14 00:00:01', 'type' => 'a', 'value' => 2],
            ['date' => '2026-12-14 12:00:00', 'type' => 'a', 'value' => 3],
        ]);

        $this->withToken('test-token')
            ->get('api/v1/hifis-kpis?since=2026-12-13T00:00:01%2B00:00')
            ->assertStatus(200)
            ->assertExactJson([
                ['date' => '2026-12-14T00:00:01+00:00', 'values' => ['a' => 2, 'b' => 2.5]],
                ['date' => '2026-12-14T12:00:00+00:00', 'values' => ['a' => 3]],
            ]);
    }

    public function testIndexSinceTimezone()
    {
        DB::table('hifis_kpis')->insert([
            ['date' => '2026-12-13 23:30:00', 'type' => 'a', 'value' => 1],
        ]);

        // 2026-12-14 00:00:00+01:00 is 2026-12-13 23:00:00 UTC.
        $this->withToken('test-token')
            ->get('api/v1/hifis-kpis?since=2026-12-14T00:00:00%2B01:00')
            ->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function testIndexValidation()
    {
        $this->withToken('test-token')
            ->get('api/v1/hifis-kpis')
            ->assertStatus(422);

        $this->withToken('test-token')
            ->get('api/v1/hifis-kpis?since=abc')
            ->assertStatus(422);
    }

    public function testIndexMissingToken()
    {
        $this->get('api/v1/hifis-kpis?since=2026-12-13')->assertStatus(401);
    }

    public function testIndexWrongToken()
    {
        $this->withToken('wrong')
            ->get('api/v1/hifis-kpis?since=2026-12-13')
            ->assertStatus(401);
    }

    public function testIndexTokenNotConfigured()
    {
        Config::set('hifis_kpis.token', null);
        $this->withToken('')
            ->get('api/v1/hifis-kpis?since=2026-12-13')
            ->assertStatus(401);
    }
}
