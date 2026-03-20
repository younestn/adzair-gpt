<?php

namespace App\Services\Publisher;

use App\Enums\DomainVerificationMethod;
use App\Models\Domain;
use App\Models\User;
use App\Repositories\DomainRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DomainService
{
    public function __construct(private readonly DomainRepository $domainRepository)
    {
    }

    public function paginated(User $publisher): LengthAwarePaginator
    {
        return $this->domainRepository->paginateForPublisher($publisher);
    }

    public function create(User $publisher, array $data): Domain
    {
        return DB::transaction(function () use ($publisher, $data) {
            $domain = $publisher->domains()->create([
                'domain' => $data['domain'],
                'category' => $data['category'],
                'status' => 'pending_verification',
                'adult_allowed' => (bool) ($data['adult_allowed'] ?? false),
                'monthly_visits' => $data['monthly_visits'] ?? 0,
            ]);

            $domain->verifications()->create([
                'method' => $data['verification_method'],
                'verification_token' => Str::upper(Str::random(24)),
                'status' => 'pending',
            ]);

            return $domain;
        });
    }

    public function markVerified(User $publisher, int $domainId): Domain
    {
        $domain = $this->domainRepository->findOwnedByPublisher($publisher, $domainId);
        $verification = $domain->verifications()->latest('id')->firstOrFail();

        DB::transaction(function () use ($domain, $verification) {
            $verification->forceFill([
                'status' => 'verified',
                'verified_at' => now(),
            ])->save();

            $domain->forceFill([
                'status' => 'verified',
            ])->save();
        });

        return $domain->fresh('verifications');
    }

    public function verificationHint(DomainVerificationMethod|string $method, string $token): string
    {
        $resolvedMethod = $method instanceof DomainVerificationMethod ? $method : DomainVerificationMethod::from($method);

        return match ($resolvedMethod) {
            DomainVerificationMethod::Dns => "Add a TXT record with token: {$token}",
            DomainVerificationMethod::Meta => "Add <meta name=\"adzair-verification\" content=\"{$token}\"> to your homepage.",
        };
    }
}
