@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 mb-1">إنشاء حملة إعلانية</h1>
        <p class="text-secondary mb-0">النسخة الحالية تغطي البيانات الأساسية قبل الانتقال لرفع الـ creatives والاستهداف المتقدم.</p>
    </div>
</div>

<div class="panel rounded-4 p-4">
    <form method="POST" action="{{ route('advertiser.campaigns.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6"><label class="form-label">اسم الحملة</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label">نوع الإعلان</label><select name="ad_type" class="form-select"><option value="banner">Banner</option><option value="native">Native</option><option value="interstitial">Interstitial</option><option value="popup">Popup</option><option value="popunder">Popunder</option><option value="push_notification">Push Notification</option><option value="in_page_push">In-Page Push</option></select></div>
        <div class="col-md-3"><label class="form-label">نموذج التسعير</label><select name="bid_model" class="form-select"><option value="cpc">CPC</option><option value="cpm">CPM</option></select></div>
        <div class="col-md-4"><label class="form-label">قيمة المزايدة</label><input type="number" step="0.0001" min="0.0001" name="bid_amount" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">الميزانية الكلية</label><input type="number" step="0.01" min="1" name="total_budget" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">الميزانية اليومية</label><input type="number" step="0.01" min="1" name="daily_budget" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Frequency Cap</label><input type="number" min="1" max="50" name="frequency_cap" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">تاريخ البداية</label><input type="datetime-local" name="starts_at" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">تاريخ النهاية</label><input type="datetime-local" name="ends_at" class="form-control"></div>
        <div class="col-12 d-grid mt-3"><button class="btn btn-info btn-lg">حفظ وإرسال للمراجعة</button></div>
    </form>
</div>
@endsection
