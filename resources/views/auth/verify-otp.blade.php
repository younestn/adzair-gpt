@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="auth-card rounded-4 shadow p-4">
                <h1 class="h3 mb-3">التحقق من البريد عبر OTP</h1>
                <p class="text-light-emphasis">أدخل الرمز المرسل إلى: <strong>{{ $email }}</strong></p>
                <form method="POST" action="{{ route('verification.otp.verify') }}" class="row g-3">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <div class="col-12">
                        <label class="form-label">رمز التحقق</label>
                        <input type="text" name="code" class="form-control" maxlength="6" required>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-info btn-lg">تأكيد الرمز</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
