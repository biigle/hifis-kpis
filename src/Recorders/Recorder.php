<?php

namespace Biigle\Modules\HifisKpis\Recorders;

abstract class Recorder
{
    /**
     * Determine the current KPI values.
     *
     * @return array<string, float> Values keyed by their type. The types must be unique across all recorders.
     */
    abstract public function record(): array;
}
