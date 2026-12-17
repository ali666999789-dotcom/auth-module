<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class VerificationCodeController extends Controller
{
    private const RESEND_COOLDOWN = 60;

    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $record = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        $remainingSeconds = 0;

        if ($record && $record->last_sent_at) {
            $elapsed = (int) Carbon::parse($record->last_sent_at)->diffInSeconds(now());
            if ($elapsed < self::RESEND_COOLDOWN) {
                $remainingSeconds = self::RESEND_COOLDOWN - $elapsed;
            }
        }

        return view('auth.verify-code', [
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $record = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        if (! $record) {
            return back()->withErrors([
                'code' => 'لا يوجد رمز تحقق فعال لهذا الحساب، يرجى طلب رمز جديد.',
            ]);
        }

        if (now()->greaterThan($record->expires_at)) {
            return back()->withErrors([
                'code' => 'انتهت صلاحية رمز التحقق، يرجى طلب رمز جديد.',
            ]);
        }

        $maxAttempts = 5;
        if ($record->attempts >= $maxAttempts) {
            return back()->withErrors([
                'code' => 'تجاوزت الحد المسموح من المحاولات، يرجى طلب رمز جديد.',
            ]);
        }

        if (! Hash::check($request->code, $record->code)) {
            DB::table('email_verification_codes')
                ->where('user_id', $user->id)
                ->update([
                    'attempts' => $record->attempts + 1,
                ]);

            return back()->withErrors([
                'code' => 'رمز التحقق غير صحيح.',
            ]);
        }

        $user->markEmailAsVerified();

        DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->delete();

        return redirect()->route('dashboard')
            ->with('success', 'تم تأكيد بريدك الإلكتروني بنجاح.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $record = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        if ($record && $record->last_sent_at) {
            $elapsed = (int) Carbon::parse($record->last_sent_at)->diffInSeconds(now());

            if ($elapsed < self::RESEND_COOLDOWN) {
                $remaining = self::RESEND_COOLDOWN - $elapsed;

                return back()->withErrors([
                    'code' => "يرجى الانتظار {$remaining} ثانية قبل طلب رمز جديد.",
                ]);
            }
        }

        $plainCode = (string) random_int(100000, 999999);
        $now = now();

        DB::table('email_verification_codes')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'code' => Hash::make($plainCode),
                'attempts' => 0,
                'expires_at' => $now->copy()->addMinutes(10),
                'last_sent_at' => $now,
            ]
        );

        Mail::to($user->email)->send(new VerificationCodeMail($plainCode));

        return back()->with('status', 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.');
    }
}