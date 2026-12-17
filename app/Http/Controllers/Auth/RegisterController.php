<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
 public function create(): View
 {
     return view('auth.register');
 }
 public function store(Request $request):RedirectResponse
 {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users'],
        'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
    ]);
    $user = User::create($data);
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
     Auth::login($user);
     $request->session()->regenerate();
     return redirect()->route('verification.code.notice')
     ->with('status', 'تم إرسال رمز التحقق إلى بريدك الإلكتروني.');
 }
}