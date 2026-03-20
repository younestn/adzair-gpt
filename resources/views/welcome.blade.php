@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="hero-card rounded-4 p-5 mb-5 shadow-lg">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge text-bg-info mb-3">Step 2 Bootstrap</span>
                <h1 class="display-5 fw-bold">منصة <span class="accent">AdzAir</span> للشبكات الإعلانية</h1>
                <p class="lead text-light-emphasis mt-3">
                    انطلاقة أولية للواجهة العامة مع مسارين تسجيل منفصلين للمعلنين والناشرين، وتجهيز تدفق التحقق عبر OTP للبريد الإلكتروني.
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('register.advertiser') }}" class="btn btn-info btn-lg">ابدأ كمعلن</a>
                    <a href="{{ route('register.publisher') }}" class="btn btn-outline-light btn-lg">ابدأ كناشر</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">تسجيل الدخول</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="feature-card rounded-4 p-4 h-100">
                    <h2 class="h4 mb-3">ما الذي أنجزناه في Step 2؟</h2>
                    <ul class="mb-0 small text-light-emphasis">
                        <li>Laravel-ready structure للمصادقة متعددة الأدوار.</li>
                        <li>طلبات Form Requests منفصلة للمعلن والناشر.</li>
                        <li>OTP verification flow مبدئي للبريد الإلكتروني.</li>
                        <li>توجيه تلقائي للوحة المناسبة حسب الدور.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
