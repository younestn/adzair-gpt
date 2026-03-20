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
<div class="mb-4"><h1 class="h2 mb-1">إنشاء Zone جديدة</h1><p class="text-secondary mb-0">اختر نطاقًا موثّقًا ثم حدّد نوع الإعلانات وآلية العرض.</p></div>
<div class="panel rounded-4 p-4">
    <form method="POST" action="{{ route('publisher.zones.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6"><label class="form-label">النطاق</label><select name="domain_id" class="form-select" required>@foreach ($domains as $domain)<option value="{{ $domain->id }}">{{ $domain->domain }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">اسم الـ Zone</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">نوع الإعلان</label><select name="ad_type" class="form-select"><option value="banner">Banner</option><option value="native">Native</option><option value="interstitial">Interstitial</option><option value="popup">Popup</option><option value="popunder">Popunder</option><option value="push_notification">Push Notification</option><option value="in_page_push">In-Page Push</option></select></div>
        <div class="col-md-4"><label class="form-label">طريقة العرض</label><select name="display_mode" class="form-select"><option value="standard">Standard</option><option value="sticky_top">Sticky Top</option><option value="sticky_bottom">Sticky Bottom</option><option value="full_page">Full Page</option><option value="pop_in">Pop-In</option></select></div>
        <div class="col-md-2"><label class="form-label">Width</label><input type="number" name="width" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Height</label><input type="number" name="height" class="form-control"></div>
        <div class="col-12 d-grid"><button class="btn btn-info btn-lg">إنشاء Zone</button></div>
    </form>
</div>
@endsection
