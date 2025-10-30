<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use App\Models\VehicleMaintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct()
    {
        // Only admin can access user management
        $this->middleware('role:admin')->except(['profile', 'updateProfile']);
    }

    public function index()
    {
        $users = User::with('branch')->latest()->paginate(15);
        return view('master.users.index', compact('users'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('master.users.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|string|max:20|unique:users',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20',
            'role' => 'required|in:admin,holding,branch_manager,ga,user',
            'branch_id' => 'required|exists:branches,id',
            'password' => 'required|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['avatar', 'password_confirmation']);
        $data['password'] = bcrypt($request->password);
        $data['email_verified_at'] = now();
        $data['phone_verified_at'] = now();

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');

            if ($file->isValid()) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $avatarPath = $file->storeAs('avatars', $filename, 'public');

                if ($avatarPath) {
                    $data['avatar'] = $avatarPath;
                }
            }
        }

        User::create($data);

        return redirect()->route('master.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load('branch');
        return view('master.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $branches = Branch::where('is_active', true)->get();
        return view('master.users.edit', compact('user', 'branches'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'employee_id' => 'required|string|max:20|unique:users,employee_id,' . $user->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'role' => 'required|in:admin,holding,branch_manager,ga,user',
            'branch_id' => 'required|exists:branches,id',
            'password' => 'nullable|string|min:8|confirmed',
            'is_active' => 'boolean',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'avatar']);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');

            if ($file->isValid()) {
                // Delete old avatar if exists
                if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                    \Storage::disk('public')->delete($user->avatar);
                }

                $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                $avatarPath = $file->storeAs('avatars', $filename, 'public');

                if ($avatarPath) {
                    $data['avatar'] = $avatarPath;
                } else {
                    return redirect()->back()->with('error', 'Gagal mengupload avatar.');
                }
            } else {
                return redirect()->back()->with('error', 'File avatar tidak valid.');
            }
        }

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('master.users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return redirect()->route('master.users.index')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Prevent deleting the last admin
        if ($user->role === 'admin' && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return redirect()->route('master.users.index')->with('error', 'Tidak dapat menghapus admin terakhir.');
        }

        // Soft delete by deactivating user
        $user->update(['is_active' => false]);

        return redirect()->route('master.users.index')->with('success', 'User berhasil dinonaktifkan.');
    }

    public function activate(User $user)
    {
        $user->update(['is_active' => true]);
        return redirect()->route('master.users.index')->with('success', 'User berhasil diaktifkan.');
    }
    
    public function profile()
    {
        $user = auth()->user();
        $user->load('branch');
        $branches = Branch::where('is_active', true)->get();

        // Get user activities
        $userActivities = $this->getUserActivities($user);

        return view('profile.edit', compact('user', 'branches', 'userActivities'));
    }

    private function getUserActivities($user)
    {
        $activities = collect();

        // Get loan activities
        $loans = $user->loanRequests()
                     ->with(['vehicle', 'branch'])
                     ->orderBy('created_at', 'desc')
                     ->limit(10)
                     ->get();

        foreach ($loans as $loan) {
            $activities->push([
                'type' => 'loan',
                'action' => 'created',
                'title' => 'Membuat Peminjaman',
                'description' => "Mengajukan peminjaman kendaraan {$loan->vehicle->license_plate}",
                'status' => $loan->status,
                'date' => $loan->created_at,
                'icon' => 'bx-car',
                'color' => $this->getStatusColor($loan->status),
                'url' => route('loans.show', $loan)
            ]);

            if ($loan->approved_at) {
                $activities->push([
                    'type' => 'loan',
                    'action' => 'approved',
                    'title' => 'Peminjaman Disetujui',
                    'description' => "Peminjaman kendaraan {$loan->vehicle->license_plate} disetujui",
                    'status' => 'approved',
                    'date' => $loan->approved_at,
                    'icon' => 'bx-check-circle',
                    'color' => 'success',
                    'url' => route('loans.show', $loan)
                ]);
            }

            if ($loan->returned_at) {
                $activities->push([
                    'type' => 'loan',
                    'action' => 'returned',
                    'title' => 'Kendaraan Dikembalikan',
                    'description' => "Mengembalikan kendaraan {$loan->vehicle->license_plate}",
                    'status' => 'returned',
                    'date' => $loan->returned_at,
                    'icon' => 'bx-undo',
                    'color' => 'info',
                    'url' => route('loans.show', $loan)
                ]);
            }
        }

        // Get maintenance activities (if user created any)
        $maintenances = $user->createdMaintenances()
                           ->with(['vehicle'])
                           ->orderBy('created_at', 'desc')
                           ->limit(5)
                           ->get();

        foreach ($maintenances as $maintenance) {
            $activities->push([
                'type' => 'maintenance',
                'action' => 'created',
                'title' => 'Membuat Jadwal Maintenance',
                'description' => "Menjadwalkan maintenance untuk {$maintenance->vehicle->license_plate}",
                'status' => $maintenance->status,
                'date' => $maintenance->created_at,
                'icon' => 'bx-wrench',
                'color' => $this->getMaintenanceStatusColor($maintenance->status),
                'url' => route('maintenances.show', $maintenance)
            ]);
        }

        // Sort by date and limit
        return $activities->sortByDesc('date')->take(15);
    }

    private function getStatusColor($status)
    {
        return match($status) {
            'pending' => 'warning',
            'approved' => 'success',
            'borrowed' => 'primary',
            'returned' => 'info',
            'rejected' => 'danger',
            default => 'secondary'
        };
    }

    private function getMaintenanceStatusColor($status)
    {
        return match($status) {
            'scheduled' => 'warning',
            'in_progress' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'secondary'
        };
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        // Only admin can change branch
        if ($user->isAdmin()) {
            $rules['branch_id'] = 'required|exists:branches,id';
        }

        $request->validate($rules);

        // Verify current password if changing password
        if ($request->filled('password')) {
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak benar.']);
            }
        }

        $data = $request->only(['name', 'email', 'phone']);

        // Handle notification settings
        $data['notification_enabled'] = $request->has('notification_enabled');
        $data['notification_new_request'] = $request->has('notification_new_request');
        $data['notification_approval_needed'] = $request->has('notification_approval_needed');
        $data['notification_status_update'] = $request->has('notification_status_update');

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');

            // Validate file
            if ($file->isValid()) {
                // Delete old avatar if exists
                if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                    \Storage::disk('public')->delete($user->avatar);
                }

                // Generate unique filename
                $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                $avatarPath = $file->storeAs('avatars', $filename, 'public');

                if ($avatarPath) {
                    $data['avatar'] = $avatarPath;
                } else {
                    return redirect()->back()->with('error', 'Gagal mengupload avatar.');
                }
            } else {
                return redirect()->back()->with('error', 'File avatar tidak valid.');
            }
        }

        // Handle password change
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        // Handle branch change (admin only)
        if ($user->isAdmin() && $request->filled('branch_id')) {
            $data['branch_id'] = $request->branch_id;
        }

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profile berhasil diupdate.');
    }
}
