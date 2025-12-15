<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('lupapassword');
    }

    // =========================
    // KIRIM OTP
    // =========================
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        // ❌ EMAIL TIDAK DITEMUKAN
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email tidak terdaftar di sistem.'
            ], 404);
        }

        $otp = random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($otp),
                'created_at' => Carbon::now()
            ]
        );

        Mail::send([], [], function ($message) use ($request, $otp) {
            $message->to($request->email)
                ->subject('Kode OTP Reset Password')
                ->html("
                    <h3>Reset Password</h3>
                    <p>Kode OTP Anda:</p>
                    <h2>$otp</h2>
                    <p>Berlaku selama <b>10 menit</b>.</p>
                ");
        });

        return response()->json([
            'status' => true,
            'message' => 'Kode OTP berhasil dikirim.'
        ]);
    }

    // =========================
    // RESET PASSWORD
    // =========================
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|min:8|confirmed'
        ]);

        $reset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$reset || !Hash::check($request->otp, $reset->token)) {
            return back()->with('error', 'Kode OTP salah.');
        }

        if (Carbon::parse($reset->created_at)->addMinutes(10)->isPast()) {
            return back()->with('error', 'Kode OTP sudah kadaluarsa.');
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset.');
    }

    public function verifyOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp'   => 'required|digits:6',
    ]);

    $reset = DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->first();

    if (!$reset || !Hash::check($request->otp, $reset->token)) {
        return response()->json([
            'status' => false,
            'message' => 'Kode verifikasi salah.'
        ], 422);
    }

    if (Carbon::parse($reset->created_at)->addMinutes(10)->isPast()) {
        return response()->json([
            'status' => false,
            'message' => 'Kode verifikasi sudah kadaluarsa.'
        ], 422);
    }

    return response()->json([
        'status' => true,
        'message' => 'Kode verifikasi valid.'
    ]);
}

}
