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
<div class="mb-4"><h1 class="h2 mb-1">طلب سحب جديد</h1><p class="text-secondary mb-0">اختر الوسيلة وأدخل بيانات الاستلام.</p></div>
<div class="panel rounded-4 p-4">
    <form method="POST" action="{{ route('publisher.earnings.withdrawals.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4"><label class="form-label">بوابة السحب</label><select name="gateway" class="form-select"><option value="paypal">PayPal</option><option value="bank_transfer">Bank Transfer</option><option value="mobile_money">Mobile Money</option><option value="flixy_ccp">Flixy CCP</option></select></div>
        <div class="col-md-4"><label class="form-label">المبلغ</label><input type="number" step="0.01" min="50" name="amount" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">اسم الحساب</label><input type="text" name="account_label" class="form-control" required></div>
        <div class="col-12"><label class="form-label">رقم الحساب / IBAN / Wallet</label><input type="text" name="account_number" class="form-control" required></div>
        <div class="col-12 d-grid"><button class="btn btn-info btn-lg">إرسال الطلب</button></div>
    </form>
</div>
@endsection
