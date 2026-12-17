<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailVerificationCodeService
{
    public const CODE_EXPIRY_MINUTES = 10;
    public const MAX_ATTEMPTS = 5;
    public const RESEND_COOLDOWN_SECONDS = 60;

    public function sendNewCode(User $user): array
    {
        $record = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        if ($record && $record->last_sent_at) {
            $elapsed = (int) Carbon::parse($record->last_sent_at)->diffInSeconds(now());

            if ($elapsed < self::RESEND_COOLDOWN_SECONDS) {
                $remaining = self::RESEND_COOLDOWN_SECONDS - $elapsed;

                return [
                    'ok' => false,
                    'status' => 429,
                    'message' => "يرجى الانتظار {$remaining} ثانية قبل طلب رمز جديد.",
                    'retry_after' => $remaining,
                ];
            }
        }

        $plainCode = (string) random_int(100000, 999999);
        $now = now();

        DB::table('email_verification_codes')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'code' => Hash::make($plainCode),
                'attempts' => 0,
                'expires_at' => $now->copy()->addMinutes(self::CODE_EXPIRY_MINUTES),
                'last_sent_at' => $now,
            ]
        );

        Mail::to($user->email)->send(new VerificationCodeMail($plainCode));

        return [
            'ok' => true,
            'status' => 200,
            'message' => 'تم إرسال رمز التحقق إلى بريدك الإلكتروني.',
            'retry_after' => self::RESEND_COOLDOWN_SECONDS,
        ];
    }

    public function verifyCode(User $user, string $code): array
    {
        if ($user->hasVerifiedEmail()) {
            return [
                'ok' => true,
                'status' => 200,
                'message' => 'البريد الإلكتروني مؤكد مسبقاً.',
            ];
        }

        $record = DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->first();

        if (! $record) {
            return [
                'ok' => false,
                'status' => 404,
                'message' => 'لا يوجد رمز تحقق فعال لهذا الحساب، يرجى طلب رمز جديد.',
            ];
        }

        if (now()->greaterThan($record->expires_at)) {
            return [
                'ok' => false,
                'status' => 410,
                'message' => 'انتهت صلاحية رمز التحقق، يرجى طلب رمز جديد.',
            ];
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            return [
                'ok' => false,
                'status' => 429,
                'message' => 'تجاوزت الحد المسموح من المحاولات، يرجى طلب رمز جديد.',
            ];
        }

        if (! Hash::check($code, $record->code)) {
            DB::table('email_verification_codes')
                ->where('user_id', $user->id)
                ->update([
                    'attempts' => $record->attempts + 1,
                ]);

            return [
                'ok' => false,
                'status' => 422,
                'message' => 'رمز التحقق غير صحيح.',
            ];
        }

        $user->markEmailAsVerified();

        DB::table('email_verification_codes')
            ->where('user_id', $user->id)
            ->delete();

        return [
            'ok' => true,
            'status' => 200,
            'message' => 'تم تأكيد بريدك الإلكتروني بنجاح.',
        ];
    }
}