@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="auth-card rounded-4 shadow p-4">
                <h1 class="h3 mb-4">تسجيل الدخول</h1>
                <form method="POST" action="{{ route('login') }}" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-12 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" value="1" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">تذكرني</label>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-info btn-lg">دخول</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
