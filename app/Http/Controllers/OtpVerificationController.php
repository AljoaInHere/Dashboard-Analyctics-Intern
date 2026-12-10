<?php

namespace App\Http\Controllers;

use App\Mail\OtpVerificationMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class OtpVerificationController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->email_verified_at) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-otp', [
            'email' => $request->user()->email,
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ], [
            'otp_code.required' => 'Kode OTP wajib diisi.',
            'otp_code.digits'   => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        $user = $request->user();

        if (! $user->otp_code || $user->otp_code !== $request->otp_code) {
            return back()->withErrors(['otp_code' => 'Kode OTP tidak sesuai. Silakan periksa kembali email Anda.']);
        }

        if ($user->otp_expires_at && now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp_code' => 'Kode OTP sudah kedaluwarsa. Klik tombol Kirim Ulang OTP.']);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'otp_code'          => null,
            'otp_expires_at'    => null,
        ])->save();

        return redirect()->route('dashboard')->with('status', 'Email berhasil diverifikasi!');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();
        $otp = (string) random_int(100000, 999999);

        $user->forceFill([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ])->save();

        Mail::to($user->email)->send(new OtpVerificationMail($otp, $user->name));

        return back()->with('status', 'Kode OTP baru telah dikirim ke ' . $user->email);
    }
}