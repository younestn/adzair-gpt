@extends('layouts.dashboard')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-1">طلب إيداع جديد</h1>
    <p class="text-secondary mb-0">ابدأ مع PayPal أو BaridiMob أو تحويل بنكي يدوي.</p>
</div>

<div class="panel rounded-4 p-4">
    <form method="POST" action="{{ route('advertiser.deposits.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4"><label class="form-label">بوابة الدفع</label><select name="gateway" class="form-select"><option value="paypal">PayPal</option><option value="baridimob">BaridiMob</option><option value="manual_bank_transfer">Manual Bank Transfer</option></select></div>
        <div class="col-md-4"><label class="form-label">المبلغ</label><input type="number" name="amount" step="0.01" min="10" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">مرجع العملية</label><input type="text" name="gateway_reference" class="form-control"></div>
        <div class="col-12"><label class="form-label">ملاحظات</label><textarea name="notes" rows="4" class="form-control"></textarea></div>
        <div class="col-12 d-grid"><button class="btn btn-info btn-lg">إرسال طلب الإيداع</button></div>
    </form>
</div>
@endsection
