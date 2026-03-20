<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterAdvertiserRequest;
use App\Http\Requests\Auth\RegisterPublisherRequest;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function createAdvertiser(): View
    {
        return view('auth.register-advertiser');
    }

    public function storeAdvertiser(RegisterAdvertiserRequest $request): RedirectResponse
    {
        return $this->register($request->validated(), UserRole::Advertiser);
    }

    public function createPublisher(): View
    {
        return view('auth.register-publisher');
    }

    public function storePublisher(RegisterPublisherRequest $request): RedirectResponse
    {
        return $this->register($request->validated(), UserRole::Publisher);
    }

    protected function register(array $data, UserRole $role): RedirectResponse
    {
        $user = DB::transaction(function () use ($data, $role) {
            $user = User::query()->create([
                'role' => $role,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
                'locale' => $data['locale'],
                'status' => 'pending_verification',
            ]);

            $user->profile()->create([
                'company_name' => $data['company_name'] ?? null,
                'contact_name' => $data['name'],
                'country_code' => strtoupper($data['country_code'] ?? ''),
                'preferences' => [
                    'dark_mode' => false,
                    'marketing_emails' => true,
                    'registration_source' => 'landing_page',
                    'publisher_website' => $data['website'] ?? null,
                ],
            ]);

            $otp = EmailOtp::query()->create([
                'user_id' => $user->id,
                'code' => (string) random_int(100000, 999999),
                'expires_at' => now()->addMinutes(15),
            ]);

            // Placeholder until notification channels are wired in Step 4.
            logger()->info('Email OTP generated for user registration.', [
                'user_id' => $user->id,
                'email' => $user->email,
                'otp' => $otp->code,
                'trace' => Str::uuid()->toString(),
            ]);

            return $user;
        });

        event(new Registered($user));

        return redirect()
            ->route('verification.otp.notice', ['email' => $user->email])
            ->with('status', __('messages.registration_success'));
    }
}
