<?php

namespace Biigle\Modules\HifisKpis\Recorders;

use Biigle\User;

class TotalUsers extends Recorder
{
    public function getType(): string
    {
        return 'total_users';
    }

    public function getValue(): float
    {
        return User::count();
    }
}
