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
    <div>
        <h1 class="h2 mb-1">لوحة الناشر</h1>
        <p class="text-secondary mb-0">إدارة النطاقات، المناطق الإعلانية، الأرباح، والسحوبات.</p>
    </div>
    <a href="{{ route('publisher.domains.create') }}" class="btn btn-info">إضافة نطاق جديد</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">النطاقات</div><div class="display-6 fw-bold">{{ $summary['domains_count'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">الموثقة</div><div class="display-6 fw-bold">{{ $summary['verified_domains_count'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">المناطق الإعلانية</div><div class="display-6 fw-bold">{{ $summary['zones_count'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">الرصيد</div><div class="display-6 fw-bold">${{ number_format($summary['wallet_balance'], 2) }}</div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel rounded-4 p-4 h-100">
            <h2 class="h5 mb-3">ملخص الأداء</h2>
            <div class="row g-3">
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">Impressions</div><strong>{{ number_format($report['totals']['impressions']) }}</strong></div></div>
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">Clicks</div><strong>{{ number_format($report['totals']['clicks']) }}</strong></div></div>
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">Revenue</div><strong>${{ number_format($report['totals']['revenue'], 2) }}</strong></div></div>
                <div class="col-md-3"><div class="bg-dark rounded-3 p-3"><div class="small text-secondary">eCPM</div><strong>${{ $report['totals']['ecpm'] }}</strong></div></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel rounded-4 p-4 h-100">
            <h2 class="h5 mb-3">إجراءات سريعة</h2>
            <div class="d-grid gap-2">
                <a href="{{ route('publisher.zones.create') }}" class="btn btn-outline-info">إنشاء Zone</a>
                <a href="{{ route('publisher.earnings.withdrawals.create') }}" class="btn btn-outline-light">طلب سحب</a>
                <a href="{{ route('publisher.reports.index') }}" class="btn btn-outline-secondary">عرض التقارير</a>
            </div>
        </div>
    </div>
</div>
@endsection
