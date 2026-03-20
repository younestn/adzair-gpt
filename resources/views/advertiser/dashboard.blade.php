@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-1">لوحة المعلن</h1>
        <p class="text-secondary mb-0">ملخص سريع للحملات، الرصيد، والإيداعات المعلقة.</p>
    </div>
    <a href="{{ route('advertiser.campaigns.create') }}" class="btn btn-info">إنشاء حملة جديدة</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">الحملات النشطة</div><div class="display-6 fw-bold">{{ $summary['active_campaigns'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">قيد المراجعة</div><div class="display-6 fw-bold">{{ $summary['pending_campaigns'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">إجمالي الحملات</div><div class="display-6 fw-bold">{{ $summary['total_campaigns'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">الرصيد الحالي</div><div class="display-6 fw-bold">${{ number_format($summary['wallet_balance'], 2) }}</div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel rounded-4 p-4 h-100">
            <h2 class="h5 mb-3">ملخص الأداء</h2>
            <div class="row g-3">
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">Impressions</div><strong>{{ number_format($performance['totals']['impressions']) }}</strong></div></div>
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">Clicks</div><strong>{{ number_format($performance['totals']['clicks']) }}</strong></div></div>
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">CTR</div><strong>{{ $performance['totals']['ctr'] }}%</strong></div></div>
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">Spend</div><strong>${{ number_format($performance['totals']['spend'], 2) }}</strong></div></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel rounded-4 p-4 h-100">
            <h2 class="h5 mb-3">إجراءات سريعة</h2>
            <div class="d-grid gap-2">
                <a href="{{ route('advertiser.campaigns.create') }}" class="btn btn-outline-info">إنشاء حملة</a>
                <a href="{{ route('advertiser.deposits.create') }}" class="btn btn-outline-light">طلب إيداع</a>
                <a href="{{ route('advertiser.reports.index') }}" class="btn btn-outline-secondary">عرض التقارير</a>
            </div>
        </div>
    </div>
</div>
@endsection
