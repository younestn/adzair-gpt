@extends('layouts.dashboard', ['brandName' => 'AdzAir Admin', 'panelLabel' => 'Admin Panel', 'panelLinks' => [
    ['href' => route('admin.dashboard'), 'label' => 'Dashboard'],
    ['href' => route('admin.advertisers.index'), 'label' => 'Advertisers'],
    ['href' => route('admin.publishers.index'), 'label' => 'Publishers'],
    ['href' => route('admin.campaigns.index'), 'label' => 'Campaigns'],
    ['href' => route('admin.finance.index'), 'label' => 'Finance'],
    ['href' => route('admin.settings.index'), 'label' => 'Settings'],
]])
@section('content')
<div class="mb-4"><h1 class="h2 mb-1">إدارة المعلنين</h1><p class="text-secondary mb-0">بحث، مراجعة، وحظر/تفعيل حسابات المعلنين.</p></div>
<div class="panel rounded-4 p-4 mb-4"><form method="GET" class="row g-3"><div class="col-md-6"><input name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="بحث"></div><div class="col-md-4"><input name="status" value="{{ $filters['status'] ?? '' }}" class="form-control" placeholder="status"></div><div class="col-md-2 d-grid"><button class="btn btn-outline-light">فلترة</button></div></form></div>
<div class="panel rounded-4 p-0 overflow-hidden"><div class="table-responsive"><table class="table table-dark table-hover mb-0"><thead><tr><th>الاسم</th><th>البريد</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody>@forelse($advertisers as $advertiser)<tr><td>{{ $advertiser->name }}</td><td>{{ $advertiser->email }}</td><td>{{ $advertiser->status }}</td><td><form method="POST" action="{{ route('admin.advertisers.status.update', $advertiser) }}" class="d-flex gap-2">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm bg-dark text-light border-secondary"><option value="active">active</option><option value="pending">pending</option><option value="banned">banned</option></select><button class="btn btn-sm btn-outline-light">حفظ</button></form></td></tr>@empty<tr><td colspan="4" class="text-center text-secondary py-4">لا يوجد معلنون.</td></tr>@endforelse</tbody></table></div></div>
@endsection
