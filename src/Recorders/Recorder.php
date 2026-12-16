<?php

namespace Biigle\Modules\HifisKpis\Recorders;

abstract class Recorder
{
    /**
     * SQL expression for the normalized user affiliation. Affiliation is free text
     * entered by users, so case and surrounding whitespace are ignored. NULL is
     * treated as an empty affiliation.
     */
    const AFFILIATION_EXPRESSION = "LOWER(TRIM(COALESCE(affiliation, '')))";

    /**
     * Determine the current KPI values.
     *
     * @return array<string, float> Values keyed by their type. The types must be unique across all recorders.
     */
    abstract public function record(): array;
}
