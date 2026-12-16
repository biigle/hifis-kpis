<?php

namespace Biigle\Modules\HifisKpis\Http\Controllers\Api;

use Biigle\Http\Controllers\Api\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KpisController extends Controller
{
    /**
     * Get all recorded KPI values after the given date.
     *
     * @api {get} hifis-kpis Get HIFIS KPIs
     * @apiGroup HifisKpis
     * @apiName IndexHifisKpis
     * @apiDescription Requires the static token as bearer token.
     *
     * @apiParam (Required parameters) {String} since ISO 8601 date or date-time. Only values recorded after this are returned.
     *
     * @apiSuccessExample {json} Success response:
     * [
     *    {
     *       "date": "2026-12-16T00:05:03+00:00",
     *       "values": {
     *          "total_users": 1234
     *       }
     *    }
     * ]
     */
    public function index(Request $request)
    {
        // Validate manually so the CI job always gets JSON, regardless of the Accept
        // header.
        $validator = Validator::make($request->all(), [
            'since' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // The column has no time zone and values are stored in UTC.
        $since = Carbon::parse($request->input('since'))->utc()->toDateTimeString();

        return DB::table('hifis_kpis')
            ->where('date', '>', $since)
            ->orderBy('date')
            ->orderBy('type')
            ->get()
            ->groupBy('date')
            ->map(fn ($rows, $date) => [
                'date' => Carbon::parse($date, 'UTC')->toIso8601String(),
                'values' => $rows->mapWithKeys(fn ($row) => [$row->type => (float) $row->value]),
            ])
            ->values();
    }
}
