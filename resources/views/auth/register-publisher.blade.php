@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="auth-card rounded-4 shadow p-4">
                <h1 class="h3 mb-4">تسجيل حساب ناشر</h1>
                <form method="POST" action="{{ route('register.publisher') }}" class="row g-3">
                    @csrf
                    <input type="hidden" name="role" value="publisher">
                    <div class="col-md-6">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">اسم الشركة</label>
                        <input type="text" name="company_name" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">الهاتف</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">الموقع الأولي</label>
                        <input type="url" name="website" class="form-control" placeholder="https://example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">الدولة</label>
                        <input type="text" name="country_code" class="form-control" maxlength="2" placeholder="DZ">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">اللغة</label>
                        <select name="locale" class="form-select">
                            <option value="ar">العربية</option>
                            <option value="en">English</option>
                            <option value="fr">Français</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-info btn-lg">إنشاء حساب ناشر</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
