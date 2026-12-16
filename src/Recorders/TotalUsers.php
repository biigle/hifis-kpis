<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\User;

class TotalUsers extends Recorder
{
    public function record(): array
    {
        return ['total_users' => User::count()];
    }
}
