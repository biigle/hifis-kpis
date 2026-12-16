<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\User;

class ActiveUsers30d extends Recorder
{
    public function record(): array
    {
        // login_at only stores the latest login, so only windows that end "now" can be
        // counted exactly.
        $count = User::where('login_at', '>=', now()->subDays(30))->count();

        return ['active_users_30d' => $count];
    }
}
