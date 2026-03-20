<?php

namespace App\Services\Fraud;

use App\Repositories\Fraud\FraudRepository;
use Illuminate\Http\Request;

class FraudDetectionService
{
    public function __construct(private readonly FraudRepository $fraudRepository)
    {
    }

    public function assess(Request $request, ?int $campaignId = null): array
    {
        $ip = (string) $request->ip();
        $clicks = $this->fraudRepository->recentClicksByIp($ip);
        $impressions = $this->fraudRepository->recentImpressionsByIp($ip);
        $blacklisted = $this->fraudRepository->isBlacklisted($ip);

        $risk = 0;
        $type = null;
        $evidence = [
            'recent_clicks_5m' => $clicks,
            'recent_impressions_5m' => $impressions,
            'user_agent' => (string) $request->userAgent(),
        ];

        if ($blacklisted) {
            $risk += 90;
            $type = 'blacklisted_ip';
        }

        if ($clicks >= 10) {
            $risk += 50;
            $type ??= 'click_bomb';
        }

        if ($impressions >= 100) {
            $risk += 25;
            $type ??= 'impression_spike';
        }

        if ($risk > 0) {
            $this->fraudRepository->log([
                'user_id' => null,
                'campaign_id' => $campaignId,
                'ip_address' => $ip,
                'fraud_type' => $type ?? 'suspicious_activity',
                'risk_score' => min($risk, 100),
                'evidence' => $evidence,
            ]);
        }

        return [
            'is_suspicious' => $risk >= 50,
            'risk_score' => min($risk, 100),
            'fraud_type' => $type,
            'evidence' => $evidence,
        ];
    }
}
