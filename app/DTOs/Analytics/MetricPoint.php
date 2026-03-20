<?php

namespace App\DTOs\Analytics;

class MetricPoint
{
    public function __construct(
        public readonly string $label,
        public readonly int $impressions,
        public readonly int $clicks,
        public readonly float $spend,
        public readonly float $revenue,
    ) {
    }

    public function toArray(): array
    {
        $ctr = $this->impressions > 0 ? round(($this->clicks / $this->impressions) * 100, 2) : 0;
        $ecpm = $this->impressions > 0 ? round(($this->revenue / $this->impressions) * 1000, 2) : 0;

        return [
            'label' => $this->label,
            'impressions' => $this->impressions,
            'clicks' => $this->clicks,
            'spend' => $this->spend,
            'revenue' => $this->revenue,
            'ctr' => $ctr,
            'ecpm' => $ecpm,
        ];
    }
}
