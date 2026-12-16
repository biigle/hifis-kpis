<?php

namespace Biigle\Modules\HifisKpis\Recorders;

abstract class Recorder
{
    /**
     * Unique identifier of the KPI. This is also used as the column name in the CSV.
     */
    abstract public function getType(): string;

    /**
     * Determine the current KPI value.
     */
    abstract public function getValue(): float;
}
