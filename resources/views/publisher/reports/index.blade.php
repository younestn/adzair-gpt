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
    <div><h1 class="h2 mb-1">تقارير الناشر</h1><p class="text-secondary mb-0">تحليل الأداء والإيرادات حسب الفترة.</p></div>
</div>
<div class="panel rounded-4 p-4 mb-4">
    <form class="row g-3" method="GET">
        <div class="col-md-4"><label class="form-label">من</label><input type="date" name="from" value="{{ $report['from'] }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">إلى</label><input type="date" name="to" value="{{ $report['to'] }}" class="form-control"></div>
        <div class="col-md-4 d-grid align-items-end"><button class="btn btn-outline-light mt-4">تحديث</button></div>
    </form>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">Impressions</div><div class="display-6 fw-bold">{{ number_format($report['totals']['impressions']) }}</div></div></div>
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">Clicks</div><div class="display-6 fw-bold">{{ number_format($report['totals']['clicks']) }}</div></div></div>
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">Revenue</div><div class="display-6 fw-bold">${{ number_format($report['totals']['revenue'], 2) }}</div></div></div>
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">eCPM</div><div class="display-6 fw-bold">${{ $report['totals']['ecpm'] }}</div></div></div>
</div>
<div class="panel rounded-4 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>التاريخ</th><th>Impressions</th><th>Clicks</th><th>Revenue</th><th>CTR</th></tr></thead>
            <tbody>
            @forelse ($report['series'] as $row)
                @php($ctr = $row->impressions_count > 0 ? round(($row->clicks_count / $row->impressions_count) * 100, 2) : 0)
                <tr>
                    <td>{{ $row->stat_date }}</td>
                    <td>{{ number_format($row->impressions_count) }}</td>
                    <td>{{ number_format($row->clicks_count) }}</td>
                    <td>${{ number_format($row->revenue, 2) }}</td>
                    <td>{{ $ctr }}%</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-5">لا توجد بيانات ضمن الفترة المحددة.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
