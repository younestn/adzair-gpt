<?php

namespace App\Services\Fraud;

use App\Repositories\Fraud\FraudRepository;

class FraudMonitoringService
{
    public function __construct(private readonly FraudRepository $fraudRepository)
    {
    }

    public function dashboard(): array
    {
        return [
            'logs' => $this->fraudRepository->logs(),
            'blacklist' => $this->fraudRepository->blacklist(),
        ];
    }

    public function blacklistIp(array $data)
    {
        return $this->fraudRepository->blacklistIp($data);
    }
}
