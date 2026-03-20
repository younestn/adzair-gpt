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
<div class="mb-4"><h1 class="h2 mb-1">إضافة نطاق جديد</h1><p class="text-secondary mb-0">أدخل الموقع وحدد طريقة التحقق المناسبة.</p></div>
<div class="panel rounded-4 p-4">
    <form method="POST" action="{{ route('publisher.domains.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6"><label class="form-label">الدومين</label><input type="text" name="domain" class="form-control" placeholder="example.com" required></div>
        <div class="col-md-6"><label class="form-label">الفئة</label><input type="text" name="category" class="form-control" placeholder="news / tech / sports" required></div>
        <div class="col-md-6"><label class="form-label">الزيارات الشهرية</label><input type="number" name="monthly_visits" class="form-control" min="0"></div>
        <div class="col-md-6"><label class="form-label">طريقة التحقق</label><select name="verification_method" class="form-select"><option value="dns">DNS TXT</option><option value="meta">Meta Tag</option></select></div>
        <div class="col-12 form-check"><input class="form-check-input" type="checkbox" value="1" name="adult_allowed" id="adultAllowed"><label class="form-check-label" for="adultAllowed">السماح بالمحتوى البالغ</label></div>
        <div class="col-12 d-grid"><button class="btn btn-info btn-lg">إضافة النطاق</button></div>
    </form>
</div>
@endsection
