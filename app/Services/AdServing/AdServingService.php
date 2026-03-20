<?php

namespace App\Services\AdServing;

use App\Models\AdCreative;
use App\Models\Click;
use App\Models\Impression;
use App\Repositories\AdServing\AdServingRepository;
use App\Services\Fraud\FraudDetectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AdServingService
{
    public function __construct(
        private readonly AdServingRepository $adServingRepository,
        private readonly FraudDetectionService $fraudDetectionService,
    ) {
    }

    public function resolveAd(array $payload): array
    {
        $zone = $this->adServingRepository->zoneBySlug($payload['zone']);
        $campaign = $this->adServingRepository->eligibleCampaignsForZone($zone)->first();

        if (! $campaign) {
            return [
                'zone' => $zone,
                'creative' => null,
                'click_url' => null,
                'impression_url' => null,
                'html' => '<div style="display:flex;align-items:center;justify-content:center;height:100%;background:#0f172a;color:#e2e8f0;border:1px dashed #475569;">Fallback Ad</div>',
            ];
        }

        /** @var AdCreative $creative */
        $creative = $campaign->creatives->first();
        $clickToken = $this->encodeToken($creative->id, $zone->id);

        return [
            'zone' => $zone,
            'creative' => $creative,
            'click_url' => route('ads.click', ['token' => $clickToken]),
            'impression_url' => route('ads.impression'),
            'html' => $this->creativeHtml($creative),
        ];
    }

    public function impression(array $data, Request $request): Impression
    {
        $assessment = $this->fraudDetectionService->assess($request, $data['campaign_id'] ?? null);

        return Impression::query()->create([
            ...Arr::only($data, ['campaign_id', 'ad_creative_id', 'ad_zone_id', 'domain_id']),
            ...$this->fingerprint($request),
            'is_suspicious' => $assessment['is_suspicious'],
        ]);
    }

    public function click(string $token, Request $request): string
    {
        [$creativeId, $zoneId] = $this->decodeToken($token);
        $creative = $this->adServingRepository->creativeById($creativeId);

        $assessment = $this->fraudDetectionService->assess($request, $creative->campaign_id);

        Click::query()->create([
            'campaign_id' => $creative->campaign_id,
            'ad_creative_id' => $creative->id,
            'ad_zone_id' => $zoneId,
            'domain_id' => null,
            ...$this->fingerprint($request),
            'is_suspicious' => $assessment['is_suspicious'],
        ]);

        return $creative->destination_url ?: url('/');
    }

    public function renderTag(array $resolved): string
    {
        $html = json_encode($resolved['html'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $impressionUrl = json_encode($resolved['impression_url'], JSON_UNESCAPED_SLASHES);
        $creativeId = $resolved['creative']?->id;
        $campaignId = $resolved['creative']?->campaign_id;
        $zoneId = $resolved['zone']->id;
        $domainId = $resolved['zone']->domain_id;

        return <<<JS
(function () {
    var script = document.currentScript;
    if (!script) return;
    var container = document.createElement('div');
    container.className = 'adzair-slot';
    container.innerHTML = {$html};
    script.parentNode.insertBefore(container, script.nextSibling);

    if ({$impressionUrl}) {
        fetch({$impressionUrl}, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
            body: JSON.stringify({
                campaign_id: {$campaignId},
                ad_creative_id: {$creativeId},
                ad_zone_id: {$zoneId},
                domain_id: {$domainId}
            })
        });
    }
})();
JS;
    }

    protected function creativeHtml(AdCreative $creative): string
    {
        if ($creative->html_code) {
            return $creative->html_code;
        }

        $destinationUrl = e($creative->destination_url ?: '#');
        $asset = e($creative->file_path ?: 'https://via.placeholder.com/300x250?text=AdzAir+Ad');
        $name = e($creative->name);

        return "<a href=\"{$destinationUrl}\" target=\"_blank\" rel=\"noopener sponsored\"><img src=\"{$asset}\" alt=\"{$name}\" style=\"max-width:100%;height:auto;display:block;\"></a>";
    }

    protected function fingerprint(Request $request): array
    {
        $agent = (string) $request->userAgent();

        return [
            'ip_address' => $request->ip(),
            'country_code' => strtoupper(substr((string) $request->header('CF-IPCountry', 'ZZ'), 0, 2)),
            'device_type' => $this->deviceType($agent),
            'os_name' => $this->platformGuess($agent),
            'browser_name' => $this->browserGuess($agent),
            'user_agent' => $agent,
            'is_suspicious' => false,
        ];
    }

    protected function deviceType(string $agent): string
    {
        return str_contains(Str::lower($agent), 'mobile') ? 'mobile' : 'desktop';
    }

    protected function platformGuess(string $agent): string
    {
        $agent = Str::lower($agent);

        return match (true) {
            str_contains($agent, 'android') => 'Android',
            str_contains($agent, 'iphone') || str_contains($agent, 'ipad') => 'iOS',
            str_contains($agent, 'mac os') => 'macOS',
            str_contains($agent, 'windows') => 'Windows',
            str_contains($agent, 'linux') => 'Linux',
            default => 'Unknown',
        };
    }

    protected function browserGuess(string $agent): string
    {
        $agent = Str::lower($agent);

        return match (true) {
            str_contains($agent, 'edg') => 'Edge',
            str_contains($agent, 'chrome') => 'Chrome',
            str_contains($agent, 'firefox') => 'Firefox',
            str_contains($agent, 'safari') => 'Safari',
            default => 'Unknown',
        };
    }

    protected function encodeToken(int $creativeId, int $zoneId): string
    {
        return rtrim(strtr(base64_encode("{$creativeId}:{$zoneId}"), '+/', '-_'), '=');
    }

    protected function decodeToken(string $token): array
    {
        $decoded = base64_decode(strtr($token, '-_', '+/'));
        abort_unless($decoded !== false && str_contains($decoded, ':'), 404);

        return array_map('intval', explode(':', $decoded, 2));
    }
}
