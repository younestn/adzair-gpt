@extends('layouts.dashboard', ['brandName' => 'AdzAir Admin', 'panelLabel' => 'Admin Panel', 'panelLinks' => [
    ['href' => route('admin.dashboard'), 'label' => 'Dashboard'],
    ['href' => route('admin.advertisers.index'), 'label' => 'Advertisers'],
    ['href' => route('admin.publishers.index'), 'label' => 'Publishers'],
    ['href' => route('admin.campaigns.index'), 'label' => 'Campaigns'],
    ['href' => route('admin.finance.index'), 'label' => 'Finance'],
    ['href' => route('admin.settings.index'), 'label' => 'Settings'],
]])
@section('content')
<div class="mb-4"><h1 class="h2 mb-1">الإعدادات</h1><p class="text-secondary mb-0">إدارة الإعدادات العامة بشكل key/value.</p></div>
<div class="panel rounded-4 p-4 mb-4"><form method="POST" action="{{ route('admin.settings.store') }}" class="row g-3">@csrf<div class="col-md-3"><input name="group" class="form-control" placeholder="group" required></div><div class="col-md-3"><input name="key" class="form-control" placeholder="key" required></div><div class="col-md-4"><input name="value" class="form-control" placeholder="value"></div><div class="col-md-2 d-grid"><button class="btn btn-info">حفظ</button></div></form></div>
<div class="panel rounded-4 p-0 overflow-hidden"><div class="table-responsive"><table class="table table-dark table-hover mb-0"><thead><tr><th>Group</th><th>Key</th><th>Value</th></tr></thead><tbody>@forelse($settings as $group => $items) @foreach($items as $setting)<tr><td>{{ $group }}</td><td>{{ $setting->key }}</td><td>{{ $setting->value }}</td></tr>@endforeach @empty <tr><td colspan="3" class="text-center text-secondary py-4">لا توجد إعدادات بعد.</td></tr>@endforelse</tbody></table></div></div>
@endsection
