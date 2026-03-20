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
    <div><h1 class="h2 mb-1">الأرباح والسحوبات</h1><p class="text-secondary mb-0">متابعة الرصيد وسجل طلبات السحب.</p></div>
    <a href="{{ route('publisher.earnings.withdrawals.create') }}" class="btn btn-info">طلب سحب</a>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-6"><div class="panel rounded-4 p-4"><div class="small text-secondary">الرصيد</div><div class="display-6 fw-bold">${{ number_format($wallet->balance, 2) }}</div></div></div>
    <div class="col-md-6"><div class="panel rounded-4 p-4"><div class="small text-secondary">الرصيد المحجوز</div><div class="display-6 fw-bold">${{ number_format($wallet->held_balance, 2) }}</div></div></div>
</div>
<div class="panel rounded-4 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>المرجع</th><th>البوابة</th><th>المبلغ</th><th>الحالة</th><th>التاريخ</th></tr></thead>
            <tbody>
            @forelse ($withdrawals as $withdrawal)
                <tr>
                    <td>{{ $withdrawal->transaction->reference }}</td>
                    <td>{{ $withdrawal->gateway }}</td>
                    <td>${{ number_format($withdrawal->transaction->amount, 2) }}</td>
                    <td><span class="badge text-bg-secondary">{{ $withdrawal->transaction->status }}</span></td>
                    <td>{{ $withdrawal->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">لا توجد طلبات سحب حتى الآن.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
