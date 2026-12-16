<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\User;

class ActiveUsers30d extends Recorder
{
    public function getType(): string
    {
        return 'active_users_30d';
    }

    public function getValue(): float
    {
        // login_at only stores the latest login, so only windows that end "now" can be
        // counted exactly.
        return User::where('login_at', '>=', now()->subDays(30))->count();
    }
}
