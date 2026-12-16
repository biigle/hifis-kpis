<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\User;

class ActiveUsersByAffiliation365d extends Recorder
{
    /**
     * Affiliations that are recorded separately. All other active users are counted
     * as "external".
     */
    const AFFILIATIONS = [
        'AWI',
        'CISPA',
        'DESY',
        'DKFZ',
        'DLR',
        'DZNE',
        'FZJ',
        'GEOMAR',
        'GFZ',
        'GSI',
        'HZB',
        'HZDR',
        'Hereon',
        'HZI',
        'HMGU',
        'KIT',
        'MDC',
        'UFZ',
    ];

    public function record(): array
    {
        // Affiliation is free text entered by users, so ignore case and surrounding
        // whitespace. NULL must be coalesced because pluck() would turn the NULL key
        // into '' and overwrite the count of empty affiliations.
        $expression = "LOWER(TRIM(COALESCE(affiliation, '')))";

        $counts = User::where('login_at', '>=', now()->subDays(365))
            ->selectRaw("{$expression} as affiliation, COUNT(*) as count")
            ->groupByRaw($expression)
            ->pluck('count', 'affiliation');

        $values = [];
        foreach (self::AFFILIATIONS as $affiliation) {
            $affiliation = strtolower($affiliation);
            $values["active_users_365d_{$affiliation}"] = (int) $counts->pull($affiliation, 0);
        }

        // Everything that was not pulled above, including users without affiliation.
        $values['active_users_365d_external'] = (int) $counts->sum();

        return $values;
    }
}
