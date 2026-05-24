<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ForgotPasswordController extends Controller
{
    public function showRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $otp = rand(100000, 999999);
        
        // Store OTP in cache for 10 minutes
        Cache::put('otp_' . $request->email, $otp, now()->addMinutes(10));

        // Send Email
        Mail::to($request->email)->send(new OtpMail($otp));

        $request->session()->put('otp_email', $request->email);

        return redirect()->route('password.verify')->with('status', 'An OTP has been sent to your email address.');
    }

    public function showVerifyForm(Request $request)
    {
        if (!$request->session()->has('otp_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'numeric', 'digits:6'],
        ]);

        $email = $request->session()->get('otp_email');
        
        if (!$email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Session expired. Please request a new OTP.']);
        }

        $cachedOtp = Cache::get('otp_' . $email);

        if (!$cachedOtp || $cachedOtp != $request->otp) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        // OTP is valid. Clear it from cache and mark session as verified
        Cache::forget('otp_' . $email);
        $request->session()->put('otp_verified_email', $email);
        $request->session()->forget('otp_email');

        return redirect()->route('password.reset');
    }

    public function showResetForm(Request $request)
    {
        if (!$request->session()->has('otp_verified_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = $request->session()->get('otp_verified_email');

        if (!$email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Session expired. Please request a new OTP.']);
        }

        $user = User::where('email', $email)->first();
        if ($user) {
            $user->password = $request->password;
            $user->save();

            $request->session()->forget('otp_verified_email');
            
            Auth::login($user);
            return redirect()->route('dashboard')->with('status', 'Password has been reset successfully.');
        }

        return redirect()->route('password.request')->withErrors(['email' => 'User not found.']);
    }
}
