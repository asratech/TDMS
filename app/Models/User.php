<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'employee_id',
        'name',
        'email',
        'phone',
        'avatar',
        'role',
        'branch_id',
        'is_active',
        'password',
        'phone_verified_at',
        'two_factor_code',
        'two_factor_expires_at',
        'notification_enabled',
        'notification_new_request',
        'notification_approval_needed',
        'notification_status_update',
        'notification_settings',
        'approval_status',
        'approved_by',
        'approved_at',
        'approval_notes'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'two_factor_expires_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'notification_enabled' => 'boolean',
        'notification_new_request' => 'boolean',
        'notification_approval_needed' => 'boolean',
        'notification_status_update' => 'boolean',
        'notification_settings' => 'array',
        'approved_at' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function loanRequests()
    {
        return $this->hasMany(LoanRequest::class);
    }

    public function createdMaintenances()
    {
        return $this->hasMany(VehicleMaintenance::class, 'user_id');
    }

    public function completedMaintenances()
    {
        return $this->hasMany(VehicleMaintenance::class, 'completed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvedUsers()
    {
        return $this->hasMany(User::class, 'approved_by');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class, 'approver_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->unread();
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isHolding()
    {
        return $this->role === 'holding';
    }

    public function isBranchManager()
    {
        return $this->role === 'branch_manager';
    }

    public function isGA()
    {
        return $this->role === 'ga';
    }

    public function isPending()
    {
        return $this->approval_status === 'pending';
    }

    public function isApproved()
    {
        return $this->approval_status === 'approved';
    }

    public function isRejected()
    {
        return $this->approval_status === 'rejected';
    }

    public function canLogin()
    {
        return $this->is_active && $this->isApproved();
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && \Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }

        // Default avatar based on name initials
        $initials = collect(explode(' ', $this->name))
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->take(2)
            ->implode('');

        return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&background=667eea&color=fff&size=200';
    }

    public function getAvatarPathAttribute()
    {
        if ($this->avatar && \Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }
        return null;
    }

    public function canEditBranch()
    {
        return auth()->user() && auth()->user()->isAdmin();
    }

    public function hasMenuPermission($menuKey, $action = 'view')
    {
        // Admin selalu memiliki akses penuh ke semua menu dan aksi
        if ($this->isAdmin()) {
            return true;
        }

        $permission = \App\Models\RoleMenuPermission::whereHas('menuPermission', function($query) use ($menuKey) {
            $query->where('menu_key', $menuKey)->where('is_active', true);
        })->where('role', $this->role)->first();

        if (!$permission) {
            return false;
        }

        switch ($action) {
            case 'view':
                return $permission->can_view;
            case 'create':
                return $permission->can_create;
            case 'edit':
                return $permission->can_edit;
            case 'delete':
                return $permission->can_delete;
            default:
                return false;
        }
    }
}
