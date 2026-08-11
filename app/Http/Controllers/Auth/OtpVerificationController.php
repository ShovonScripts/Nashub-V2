<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OtpVerificationController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('user.dashboard'));
        }

        if (!$user->verification_otp || !$user->verification_otp_expires_at) {
            return back()->withErrors(['otp' => 'No OTP requested. Please request a new verification email.']);
        }

        if (now()->gt($user->verification_otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new verification email.']);
        }

        if ($request->otp !== $user->verification_otp) {
            return back()->withErrors(['otp' => 'Invalid OTP code.']);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'verification_otp' => null,
            'verification_otp_expires_at' => null,
        ])->save();

        event(new \Illuminate\Auth\Events\Verified($user));

        return redirect()->intended(route('user.dashboard') . '?verified=1');
    }
}
