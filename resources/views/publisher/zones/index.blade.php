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
    <div><h1 class="h2 mb-1">المناطق الإعلانية</h1><p class="text-secondary mb-0">أنشئ الـ zones واطبع كود الدمج السريع.</p></div>
    <a href="{{ route('publisher.zones.create') }}" class="btn btn-info">إنشاء Zone</a>
</div>
<div class="panel rounded-4 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>الاسم</th><th>النطاق</th><th>النوع</th><th>الوضع</th><th>الكود</th></tr></thead>
            <tbody>
            @forelse ($zones as $zone)
                <tr>
                    <td>{{ $zone->name }}</td>
                    <td>{{ $zone->domain->domain }}</td>
                    <td>{{ $zone->ad_type->value }}</td>
                    <td>{{ $zone->display_mode->value }}</td>
                    <td><code>{{ $zone->embedCode() }}</code></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">لا توجد zones بعد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
