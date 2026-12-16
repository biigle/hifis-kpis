<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\User;

class UserCount extends Recorder
{
    public function record(): array
    {
        return ['user_count' => User::count()];
    }
}
