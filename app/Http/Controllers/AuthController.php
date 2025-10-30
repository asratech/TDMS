<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected $whatsAppService;

    public function __construct(WhatsAppNotificationService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    public function showLogin()
    {
        return view('auth.login-sneat');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'username' => ['Username atau password salah.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'username' => ['Akun Anda tidak aktif. Hubungi administrator.'],
            ]);
        }

        // Check approval status
        if ($user->approval_status === 'pending') {
            throw ValidationException::withMessages([
                'username' => ['Akun Anda masih menunggu persetujuan administrator. Anda akan dihubungi setelah akun disetujui.'],
            ]);
        }

        if ($user->approval_status === 'rejected') {
            throw ValidationException::withMessages([
                'username' => ['Akun Anda ditolak oleh administrator. Hubungi administrator untuk informasi lebih lanjut.'],
            ]);
        }

        // Check if 2FA is enabled and WhatsApp service is available
        $twoFactorEnabled = config('app.two_factor_enabled', true);
        $whatsappServiceAvailable = $this->whatsAppService->isWhatsAppEnabled();

        // Skip 2FA if disabled or WhatsApp service unavailable
        if (!$twoFactorEnabled || !$whatsappServiceAvailable || !$user->phone) {
            // Login directly without 2FA
            Auth::login($user);
            return redirect()->intended('/dashboard');
        }

        // Generate 2FA code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'two_factor_code' => $code,
            'two_factor_expires_at' => now()->addMinutes(5),
        ]);

        // Send 2FA code via WhatsApp
        $result = $this->whatsAppService->send2FACode($user->phone, $code);

        if (!$result['success']) {
            // If WhatsApp fails, login directly instead of showing error
            Auth::login($user);
            return redirect()->intended('/dashboard')->with('warning', 'WhatsApp service tidak tersedia. Login berhasil tanpa verifikasi 2FA.');
        }

        // Store user ID in session for 2FA verification
        Session::put('2fa_user_id', $user->id);

        return redirect()->route('auth.verify-2fa')->with('success', 'Kode verifikasi telah dikirim ke WhatsApp Anda.');
    }

    public function showVerify2FA()
    {
        if (!Session::has('2fa_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.verify-2fa');
    }

    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $userId = Session::get('2fa_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->two_factor_code !== $request->code) {
            throw ValidationException::withMessages([
                'code' => ['Kode verifikasi salah.'],
            ]);
        }

        if ($user->two_factor_expires_at < now()) {
            throw ValidationException::withMessages([
                'code' => ['Kode verifikasi sudah kadaluarsa.'],
            ]);
        }

        // Clear 2FA code
        $user->update([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ]);

        // Login user
        Auth::login($user);
        Session::forget('2fa_user_id');

        return redirect()->intended('/dashboard');
    }

    public function resend2FA()
    {
        $userId = Session::get('2fa_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        // Generate new 2FA code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'two_factor_code' => $code,
            'two_factor_expires_at' => now()->addMinutes(5),
        ]);

        // Send 2FA code via WhatsApp
        $result = $this->whatsAppService->send2FACode($user->phone, $code);

        if (!$result['success']) {
            // If WhatsApp fails, login directly
            Auth::login($user);
            Session::forget('2fa_user_id');
            return redirect()->intended('/dashboard')->with('warning', 'WhatsApp service tidak tersedia. Login berhasil tanpa verifikasi 2FA.');
        }

        return back()->with('success', 'Kode verifikasi baru telah dikirim.');
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();
        return redirect()->route('login');
    }
}
