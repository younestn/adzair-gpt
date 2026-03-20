<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailOtpVerificationController extends Controller
{
    public function notice(Request $request): View
    {
        return view('auth.verify-otp', [
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
        ]);

        $user = User::query()->where('email', $data['email'])->firstOrFail();
        $otp = EmailOtp::query()
            ->where('user_id', $user->id)
            ->whereNull('verified_at')
            ->latest('id')
            ->firstOrFail();

        abort_if($otp->isExpired(), 422, __('messages.otp_expired'));
        abort_unless(hash_equals($otp->code, $data['code']), 422, __('messages.otp_invalid'));

        $otp->forceFill([
            'verified_at' => now(),
        ])->save();

        $user->forceFill([
            'email_verified_at' => now(),
            'status' => 'active',
        ])->save();

        return redirect()
            ->route('login')
            ->with('status', __('messages.email_verified'));
    }
}
