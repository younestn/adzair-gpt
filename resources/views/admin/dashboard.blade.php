@extends('layouts.dashboard', [
    'brandName' => 'AdzAir Admin',
    'panelLabel' => 'Admin Panel',
    'panelLinks' => [
        ['href' => route('admin.dashboard'), 'label' => 'Dashboard'],
        ['href' => route('admin.advertisers.index'), 'label' => 'Advertisers'],
        ['href' => route('admin.publishers.index'), 'label' => 'Publishers'],
        ['href' => route('admin.campaigns.index'), 'label' => 'Campaigns'],
        ['href' => route('admin.finance.index'), 'label' => 'Finance'],
        ['href' => route('admin.settings.index'), 'label' => 'Settings'],
    ],
])

@section('content')
<div class="mb-4"><h1 class="h2 mb-1">لوحة الإدارة</h1><p class="text-secondary mb-0">رؤية شاملة للمعلنين، الناشرين، الحملات، والماليات.</p></div>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">Advertisers</div><div class="display-6 fw-bold">{{ $overview['kpis']['advertisers'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">Publishers</div><div class="display-6 fw-bold">{{ $overview['kpis']['publishers'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">Active Campaigns</div><div class="display-6 fw-bold">{{ $overview['kpis']['active_campaigns'] }}</div></div></div>
    <div class="col-md-3"><div class="panel stat-card rounded-4 p-4"><div class="small text-secondary">Revenue</div><div class="display-6 fw-bold">${{ number_format($overview['kpis']['revenue'], 2) }}</div></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-8"><div class="panel rounded-4 p-4"><h2 class="h5 mb-3">آخر 7 أيام</h2><div class="table-responsive"><table class="table table-dark mb-0"><thead><tr><th>التاريخ</th><th>Impressions</th><th>Clicks</th><th>Revenue</th></tr></thead><tbody>@forelse ($overview['traffic'] as $row)<tr><td>{{ $row->stat_date }}</td><td>{{ number_format($row->impressions_count) }}</td><td>{{ number_format($row->clicks_count) }}</td><td>${{ number_format($row->revenue, 2) }}</td></tr>@empty<tr><td colspan="4" class="text-center text-secondary py-4">لا توجد بيانات.</td></tr>@endforelse</tbody></table></div></div></div>
    <div class="col-lg-4"><div class="panel rounded-4 p-4"><h2 class="h5 mb-3">System Health</h2><ul class="list-group list-group-flush"><li class="list-group-item bg-transparent text-light">Queue: {{ $overview['health']['queue'] }}</li><li class="list-group-item bg-transparent text-light">Cache: {{ $overview['health']['cache'] }}</li><li class="list-group-item bg-transparent text-light">Database: {{ $overview['health']['database'] }}</li></ul></div></div>
</div>
@endsection
