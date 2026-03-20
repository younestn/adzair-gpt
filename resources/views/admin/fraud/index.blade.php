@extends('layouts.dashboard', ['brandName' => 'AdzAir Admin', 'panelLabel' => 'Admin Panel', 'panelLinks' => [
    ['href' => route('admin.dashboard'), 'label' => 'Dashboard'],
    ['href' => route('admin.advertisers.index'), 'label' => 'Advertisers'],
    ['href' => route('admin.publishers.index'), 'label' => 'Publishers'],
    ['href' => route('admin.campaigns.index'), 'label' => 'Campaigns'],
    ['href' => route('admin.finance.index'), 'label' => 'Finance'],
    ['href' => route('admin.fraud.index'), 'label' => 'Fraud'],
    ['href' => route('admin.settings.index'), 'label' => 'Settings'],
]])
@section('content')
<div class="mb-4"><h1 class="h2 mb-1">نظام مكافحة الاحتيال</h1><p class="text-secondary mb-0">مراجعة السجلات المشبوهة وإدارة الـ IP blacklist.</p></div>
<div class="panel rounded-4 p-4 mb-4"><form method="POST" action="{{ route('admin.fraud.blacklist.store') }}" class="row g-3">@csrf<div class="col-md-4"><input name="ip_address" class="form-control" placeholder="IP address" required></div><div class="col-md-4"><input name="reason" class="form-control" placeholder="reason"></div><div class="col-md-2"><input name="expires_at" type="date" class="form-control"></div><div class="col-md-2 d-grid"><button class="btn btn-danger">Blacklist</button></div></form></div>
<div class="row g-4"><div class="col-lg-7"><div class="panel rounded-4 p-0 overflow-hidden"><div class="p-4 border-bottom border-secondary-subtle"><h2 class="h5 mb-0">Fraud Logs</h2></div><div class="table-responsive"><table class="table table-dark table-hover mb-0"><thead><tr><th>IP</th><th>Type</th><th>Risk</th><th>Campaign</th></tr></thead><tbody>@forelse($fraud['logs'] as $log)<tr><td>{{ $log->ip_address }}</td><td>{{ $log->fraud_type }}</td><td>{{ $log->risk_score }}</td><td>{{ $log->campaign?->name ?? '-' }}</td></tr>@empty<tr><td colspan="4" class="text-center text-secondary py-4">لا توجد سجلات.</td></tr>@endforelse</tbody></table></div></div></div><div class="col-lg-5"><div class="panel rounded-4 p-0 overflow-hidden"><div class="p-4 border-bottom border-secondary-subtle"><h2 class="h5 mb-0">IP Blacklist</h2></div><div class="table-responsive"><table class="table table-dark table-hover mb-0"><thead><tr><th>IP</th><th>Reason</th><th>Expires</th></tr></thead><tbody>@forelse($fraud['blacklist'] as $item)<tr><td>{{ $item->ip_address }}</td><td>{{ $item->reason }}</td><td>{{ optional($item->expires_at)->format('Y-m-d') ?? 'never' }}</td></tr>@empty<tr><td colspan="3" class="text-center text-secondary py-4">لا توجد عناوين محظورة.</td></tr>@endforelse</tbody></table></div></div></div></div>
@endsection
