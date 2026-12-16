<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\User;
use Illuminate\Support\Facades\DB;

class UniqueAffiliations extends Recorder
{
    public function record(): array
    {
        // NULL must be coalesced because COUNT would ignore it, but it should be
        // counted as an empty affiliation.
        $count = User::distinct()->count(DB::raw(self::AFFILIATION_EXPRESSION));

        return ['unique_affiliations' => $count];
    }
}
