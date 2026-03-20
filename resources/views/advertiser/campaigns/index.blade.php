@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-1">إدارة الحملات</h1>
        <p class="text-secondary mb-0">تصفية الحملات ومتابعة الحالة والتكلفة الحالية.</p>
    </div>
    <a href="{{ route('advertiser.campaigns.create') }}" class="btn btn-info">حملة جديدة</a>
</div>

<div class="panel rounded-4 p-4 mb-4">
    <form class="row g-3" method="GET">
        <div class="col-md-5"><input type="text" class="form-control" name="search" placeholder="ابحث باسم الحملة" value="{{ $filters['search'] ?? '' }}"></div>
        <div class="col-md-4"><input type="text" class="form-control" name="status" placeholder="مثال: active" value="{{ $filters['status'] ?? '' }}"></div>
        <div class="col-md-3 d-grid"><button class="btn btn-outline-light">تطبيق الفلترة</button></div>
    </form>
</div>

<div class="panel rounded-4 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead><tr><th>#</th><th>الحملة</th><th>النوع</th><th>المزايدة</th><th>الحالة</th><th>الميزانية</th><th>إجراء</th></tr></thead>
            <tbody>
            @forelse ($campaigns as $campaign)
                <tr>
                    <td>{{ $campaign->id }}</td>
                    <td>
                        <strong>{{ $campaign->name }}</strong><br>
                        <small class="text-secondary">{{ optional($campaign->starts_at)->format('Y-m-d') }} → {{ optional($campaign->ends_at)->format('Y-m-d') }}</small>
                    </td>
                    <td>{{ $campaign->ad_type->value }}</td>
                    <td>{{ strtoupper($campaign->bid_model->value) }} / ${{ number_format($campaign->bid_amount, 4) }}</td>
                    <td><span class="badge text-bg-info">{{ $campaign->status->value }}</span></td>
                    <td>${{ number_format($campaign->total_budget, 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('advertiser.campaigns.status.update', $campaign) }}" class="d-flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm bg-dark text-light border-secondary">
                                <option value="draft">draft</option>
                                <option value="pending_review">pending_review</option>
                                <option value="active">active</option>
                                <option value="paused">paused</option>
                            </select>
                            <button class="btn btn-sm btn-outline-light">حفظ</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-5">لا توجد حملات حتى الآن.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
