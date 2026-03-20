@extends('layouts.dashboard', [
    'panelLabel' => 'Publisher Panel',
    'panelLinks' => [
        ['href' => route('publisher.dashboard'), 'label' => 'Dashboard'],
        ['href' => route('publisher.domains.index'), 'label' => 'Domains'],
        ['href' => route('publisher.zones.index'), 'label' => 'Ad Zones'],
        ['href' => route('publisher.earnings.index'), 'label' => 'Earnings'],
        ['href' => route('publisher.reports.index'), 'label' => 'Reports'],
    ],
])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h2 mb-1">النطاقات</h1><p class="text-secondary mb-0">إضافة المواقع ومتابعة التحقق.</p></div>
    <a href="{{ route('publisher.domains.create') }}" class="btn btn-info">إضافة نطاق</a>
</div>
<div class="panel rounded-4 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>النطاق</th><th>الفئة</th><th>الحالة</th><th>طريقة التحقق</th><th>التوجيه</th><th>إجراء</th></tr></thead>
            <tbody>
            @forelse ($domains as $domain)
                @php($verification = $domain->verifications->last())
                <tr>
                    <td>{{ $domain->domain }}</td>
                    <td>{{ $domain->category }}</td>
                    <td><span class="badge text-bg-info">{{ $domain->status }}</span></td>
                    <td>{{ $verification?->method?->value ?? '-' }}</td>
                    <td class="small text-secondary">{{ $verification ? $domainService->verificationHint($verification->method, $verification->verification_token) : '-' }}</td>
                    <td>
                        @if ($domain->status !== 'verified')
                            <form method="POST" action="{{ route('publisher.domains.verify', $domain) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-light">تأكيد التحقق</button>
                            </form>
                        @else
                            <span class="text-success">Verified</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">لا توجد نطاقات حتى الآن.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
