@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-1">المحفظة والإيداعات</h1>
        <p class="text-secondary mb-0">متابعة الرصيد الحالي وسجل طلبات الإيداع.</p>
    </div>
    <a href="{{ route('advertiser.deposits.create') }}" class="btn btn-info">طلب إيداع</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6"><div class="panel rounded-4 p-4"><div class="small text-secondary">الرصيد</div><div class="display-6 fw-bold">${{ number_format($wallet->balance, 2) }}</div></div></div>
    <div class="col-md-6"><div class="panel rounded-4 p-4"><div class="small text-secondary">الرصيد المحجوز</div><div class="display-6 fw-bold">${{ number_format($wallet->held_balance, 2) }}</div></div></div>
</div>

<div class="panel rounded-4 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0">
            <thead><tr><th>المرجع</th><th>البوابة</th><th>المبلغ</th><th>الحالة</th><th>التاريخ</th></tr></thead>
            <tbody>
            @forelse ($deposits as $deposit)
                <tr>
                    <td>{{ $deposit->transaction->reference }}</td>
                    <td>{{ $deposit->gateway }}</td>
                    <td>${{ number_format($deposit->transaction->amount, 2) }}</td>
                    <td><span class="badge text-bg-secondary">{{ $deposit->transaction->status }}</span></td>
                    <td>{{ $deposit->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">لا توجد طلبات إيداع حتى الآن.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
