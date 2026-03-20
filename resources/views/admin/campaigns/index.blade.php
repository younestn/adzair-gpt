@extends('layouts.dashboard', ['brandName' => 'AdzAir Admin', 'panelLabel' => 'Admin Panel', 'panelLinks' => [
    ['href' => route('admin.dashboard'), 'label' => 'Dashboard'],
    ['href' => route('admin.advertisers.index'), 'label' => 'Advertisers'],
    ['href' => route('admin.publishers.index'), 'label' => 'Publishers'],
    ['href' => route('admin.campaigns.index'), 'label' => 'Campaigns'],
    ['href' => route('admin.finance.index'), 'label' => 'Finance'],
    ['href' => route('admin.settings.index'), 'label' => 'Settings'],
]])
@section('content')
<div class="mb-4"><h1 class="h2 mb-1">إدارة الحملات</h1><p class="text-secondary mb-0">مراجعة الحملات وتحديث حالتها.</p></div>
<div class="panel rounded-4 p-4 mb-4"><form method="GET" class="row g-3"><div class="col-md-8"><input name="status" value="{{ $filters['status'] ?? '' }}" class="form-control" placeholder="status"></div><div class="col-md-4 d-grid"><button class="btn btn-outline-light">فلترة</button></div></form></div>
<div class="panel rounded-4 p-0 overflow-hidden"><div class="table-responsive"><table class="table table-dark table-hover mb-0"><thead><tr><th>الحملة</th><th>المعلن</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody>@forelse($campaigns as $campaign)<tr><td>{{ $campaign->name }}</td><td>{{ $campaign->advertiser->name ?? '-' }}</td><td>{{ $campaign->status->value }}</td><td><form method="POST" action="{{ route('admin.campaigns.review', $campaign) }}" class="d-flex gap-2">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm bg-dark text-light border-secondary"><option value="active">active</option><option value="rejected">rejected</option><option value="paused">paused</option><option value="pending_review">pending_review</option></select><button class="btn btn-sm btn-outline-light">حفظ</button></form></td></tr>@empty<tr><td colspan="4" class="text-center text-secondary py-4">لا توجد حملات.</td></tr>@endforelse</tbody></table></div></div>
@endsection
