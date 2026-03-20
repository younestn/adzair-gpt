@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-1">تقارير الأداء</h1>
        <p class="text-secondary mb-0">عرض مجمع للانطباعات والنقرات والإنفاق.</p>
    </div>
</div>

<div class="panel rounded-4 p-4 mb-4">
    <form class="row g-3" method="GET">
        <div class="col-md-4"><label class="form-label">من</label><input type="date" name="from" value="{{ $report['from'] }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">إلى</label><input type="date" name="to" value="{{ $report['to'] }}" class="form-control"></div>
        <div class="col-md-4 d-grid align-items-end"><button class="btn btn-outline-light mt-4">تحديث التقرير</button></div>
    </form>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">Impressions</div><div class="display-6 fw-bold">{{ number_format($report['totals']['impressions']) }}</div></div></div>
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">Clicks</div><div class="display-6 fw-bold">{{ number_format($report['totals']['clicks']) }}</div></div></div>
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">CTR</div><div class="display-6 fw-bold">{{ $report['totals']['ctr'] }}%</div></div></div>
    <div class="col-md-3"><div class="panel rounded-4 p-4"><div class="small text-secondary">Spend</div><div class="display-6 fw-bold">${{ number_format($report['totals']['spend'], 2) }}</div></div></div>
</div>

<div class="panel rounded-4 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0">
            <thead><tr><th>التاريخ</th><th>Impressions</th><th>Clicks</th><th>Spend</th></tr></thead>
            <tbody>
            @forelse ($report['series'] as $row)
                <tr>
                    <td>{{ $row->stat_date }}</td>
                    <td>{{ number_format($row->impressions_count) }}</td>
                    <td>{{ number_format($row->clicks_count) }}</td>
                    <td>${{ number_format($row->spend, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-5">لا توجد بيانات ضمن الفترة المحددة.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
