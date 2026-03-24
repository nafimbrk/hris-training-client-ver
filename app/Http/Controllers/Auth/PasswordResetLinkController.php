<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PasswordResetLinkController extends Controller
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Tampilkan halaman Forgot Password (input nomor WA)
     */
    public function create()
    {
        return Inertia::render('Auth/ForgotPassword', [
            'status' => session('status'),
        ]);
    }

    /**
     * Handle request forgot password - kirim OTP via WhatsApp
     */
    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

       $phone = $request->phone;
$formattedPhone = preg_replace('/[^0-9]/', '', $phone);

// ✅ Normalize ke format 08 (sesuai DB kamu)
if (substr($formattedPhone, 0, 2) === '62') {
    $formattedPhone = '0' . substr($formattedPhone, 2);
}

        $user = User::where('phone', $formattedPhone)->first();

        if (!$user) {
            return back()->withErrors([
                'phone' => 'Nomor WhatsApp tidak terdaftar. Silakan periksa kembali atau hubungi admin.',
            ])->withInput();
        }

        // Generate OTP 6 digit
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Simpan OTP di cache (expire 10 menit)
        $cacheKey = "password_reset_otp_{$user->id}";
        Cache::put($cacheKey, [
            'otp' => $otp,
            'user_id' => $user->id,
            'phone' => $user->phone,
        ], now()->addMinutes(10));

        // Kirim via WhatsApp
        $sent = $this->whatsappService->sendOTP($user->phone, $otp);

        if (!$sent) {
            return back()->withErrors([
                'phone' => 'Gagal mengirim kode verifikasi. Silakan coba lagi.',
            ])->withInput();
        }

        // Simpan user_id di session untuk step berikutnya
        session(['password_reset_user_id' => $user->id]);

        // ✅ Redirect ke halaman VerifyOTP
        // return Inertia::render('Auth/VerifyOTP', [
        //     'phone_masked' => $this->maskPhone($user->phone),
        //     'status' => 'Kode verifikasi telah dikirim ke WhatsApp Anda.',
        // ]);
        return redirect()->route('password.verify-otp.page')
        ->with([
            'phone_masked' => $this->maskPhone($user->phone),
            'status' => 'Kode verifikasi telah dikirim ke WhatsApp Anda.',
        ]);
    }

    /**
     * Verifikasi kode OTP
     */
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $userId = session('password_reset_user_id');

        if (!$userId) {
            return redirect()->route('password.request')
                ->withErrors(['otp' => 'Sesi expired. Silakan ulangi proses.']);
        }

        $cacheKey = "password_reset_otp_{$userId}";
        $otpData = Cache::get($cacheKey);

        if (!$otpData || $otpData['otp'] !== $request->otp) {
            return back()->withErrors([
                'otp' => 'Kode verifikasi tidak valid atau sudah expired.',
            ]);
        }

        // OTP valid, hapus dari cache
        Cache::forget($cacheKey);

        // Generate reset token
        $token = Str::random(60);

        // Store in session
        session([
            'password_reset_token' => $token,
            'password_reset_user_id' => $userId,
        ]);

        // ✅ Redirect ke halaman ResetPassword
        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
        ]);
    }

    /**
     * Reset password user
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $token = session('password_reset_token');
        $userId = session('password_reset_user_id');

        if (!$token || $token !== $request->token || !$userId) {
            return back()->withErrors([
                'token' => 'Token tidak valid. Silakan ulangi proses.',
            ]);
        }

        $user = User::find($userId);

        if (!$user) {
            return back()->withErrors([
                'email' => 'User tidak ditemukan.',
            ]);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Clear session
        session()->forget(['password_reset_token', 'password_reset_user_id']);

        // ✅ Redirect ke login dengan pesan sukses
        return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan login.');
    }

    /**
     * Resend OTP - Generate & kirim kode baru
     */
    public function resendOTP(Request $request)
    {
        $userId = session('password_reset_user_id');

        if (!$userId) {
            return response()->json(['error' => 'Sesi expired'], 400);
        }

        $user = User::find($userId);

        if (!$user || !$user->phone) {
            return response()->json(['error' => 'User tidak ditemukan'], 400);
        }

        // Generate OTP baru
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $cacheKey = "password_reset_otp_{$userId}";
        Cache::put($cacheKey, [
            'otp' => $otp,
            'user_id' => $userId,
            'phone' => $user->phone,
        ], now()->addMinutes(10));

        // Kirim via WhatsApp
        $sent = $this->whatsappService->sendOTP($user->phone, $otp);

        if ($sent) {
            // return response()->json([
            //     'success' => true, 
            //     'message' => 'Kode verifikasi telah dikirim ulang'
            // ]);
            return Inertia::render('Auth/VerifyOTP', [
                'phone_masked' => $this->maskPhone($user->phone),
                'status' => 'Kode verifikasi telah dikirim ulang',
            ]);
        }

        return response()->json(['error' => 'Gagal mengirim kode'], 500);
    }

    /**
     * Kembali ke halaman input nomor WA (untuk resend manual)
     */
    public function backToPhone()
    {
        // Clear session OTP
        session()->forget('password_reset_user_id');

        return redirect()->route('password.request')
            ->with('status', 'Silakan masukkan nomor WhatsApp Anda kembali.');
    }

    /**
     * Mask phone number for display
     */
    protected function maskPhone(string $phone): string
    {
        if (strlen($phone) >= 10) {
            return substr($phone, 0, 5) . '****' . substr($phone, -3);
        }
        return $phone;
    }
}
