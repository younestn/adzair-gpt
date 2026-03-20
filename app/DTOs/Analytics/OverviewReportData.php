<?php

namespace App\DTOs\Analytics;

class OverviewReportData
{
    public function __construct(
        public readonly array $totals,
        public readonly array $series,
    ) {
    }

    public function toArray(): array
    {
        return [
            'totals' => $this->totals,
            'series' => $this->series,
        ];
    }
}
