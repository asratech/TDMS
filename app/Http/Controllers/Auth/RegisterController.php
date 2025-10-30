<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('auth.register', compact('branches'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'regex:/^[A-Za-z0-9_\.\-]+$/', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'employee_id' => ['required', 'string', 'max:50', 'unique:users'],
            'branch_id' => ['required', 'exists:branches,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'username.unique' => 'Username sudah terpakai. Silakan pilih username lain.',
            'username.regex' => 'Username hanya boleh huruf, angka, titik, underscore, atau minus.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau login jika Anda sudah memiliki akun.',
            'employee_id.unique' => 'NIK Karyawan sudah terdaftar. Silakan gunakan NIK lain atau hubungi HRD jika terjadi kesalahan.',
            'email.email' => 'Format email tidak valid.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'branch_id.required' => 'Cabang wajib dipilih.',
            'branch_id.exists' => 'Cabang yang dipilih tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput()
                           ->with('error', 'Registrasi gagal. Periksa kembali data yang dimasukkan.');
        }

        $user = User::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'employee_id' => $request->employee_id,
            'branch_id' => $request->branch_id,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role
            'is_active' => false, // Inactive until approved
            'approval_status' => 'pending',
        ]);

        // Send notification to admins (optional)
        $this->notifyAdmins($user);

        return redirect()->route('login')
                       ->with('success', 'Registrasi berhasil! Akun Anda menunggu persetujuan admin. Anda akan dihubungi setelah akun disetujui.');
    }

    public function validateField(Request $request)
    {
        $field = $request->input('field');
        $value = $request->input('value');
        $userId = $request->input('user_id'); // For edit scenarios (optional)

        $response = ['valid' => true, 'message' => ''];

        switch ($field) {
            case 'username':
                $exists = User::where('username', $value);
                if ($userId) {
                    $exists->where('id', '!=', $userId);
                }

                if ($exists->exists()) {
                    $response = [
                        'valid' => false,
                        'message' => 'Username sudah terpakai.'
                    ];
                } elseif (!preg_match('/^[A-Za-z0-9_\.\-]+$/', $value)) {
                    $response = [
                        'valid' => false,
                        'message' => 'Username hanya boleh huruf, angka, titik, underscore, atau minus.'
                    ];
                }
                break;
            case 'email':
                $exists = User::where('email', $value);
                if ($userId) {
                    $exists->where('id', '!=', $userId);
                }

                if ($exists->exists()) {
                    $response = [
                        'valid' => false,
                        'message' => 'Email sudah terdaftar. Silakan gunakan email lain atau login jika Anda sudah memiliki akun.'
                    ];
                } elseif (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $response = [
                        'valid' => false,
                        'message' => 'Format email tidak valid.'
                    ];
                }
                break;

            case 'employee_id':
                $exists = User::where('employee_id', $value);
                if ($userId) {
                    $exists->where('id', '!=', $userId);
                }

                if ($exists->exists()) {
                    $response = [
                        'valid' => false,
                        'message' => 'ID Karyawan sudah terdaftar. Silakan gunakan ID Karyawan lain atau hubungi HRD jika terjadi kesalahan.'
                    ];
                } elseif (empty($value)) {
                    $response = [
                        'valid' => false,
                        'message' => 'ID Karyawan wajib diisi.'
                    ];
                }
                break;

            default:
                $response = [
                    'valid' => false,
                    'message' => 'Field tidak valid.'
                ];
        }

        return response()->json($response);
    }

    private function notifyAdmins($user)
    {
        // Get all admin users
        $admins = User::where('role', 'admin')
                     ->where('is_active', true)
                     ->where('approval_status', 'approved')
                     ->get();

        // Here you can implement notification logic
        // For example, send email or create in-app notifications
        foreach ($admins as $admin) {
            // Create notification or send email
            // This is a placeholder for notification implementation
        }
    }
}
