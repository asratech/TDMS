<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_number',
        'borrower_name',
        'employee_id',
        'phone',
        'category',
        'purpose',
        'loan_date',
        'return_date',
        'initial_km',
        'final_km',
        'distance_traveled',
        'vehicle_id',
        'branch_id',
        'user_id',
        'status',
        'notes',
        'approved_at',
        'approved_by',
        'actual_return_date',
        'return_notes',
        'fuel_level',
        'vehicle_condition',
        'damage_notes',
        'returned_by'
    ];

    protected $casts = [
        'loan_date' => 'datetime',
        'return_date' => 'datetime',
        'approved_at' => 'datetime',
        'actual_return_date' => 'datetime',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class);
    }

    public function vehiclePhotos()
    {
        return $this->hasMany(VehiclePhoto::class);
    }

    public function loanReturn()
    {
        return $this->hasOne(LoanReturn::class);
    }

    public static function generateTransactionNumber()
    {
        $date = now()->format('Ymd');
        $lastTransaction = self::whereDate('created_at', now())->latest()->first();
        $sequence = $lastTransaction ? (int) substr($lastTransaction->transaction_number, -4) + 1 : 1;
        return 'LN' . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check if user has unreturned vehicles
     */
    public static function userHasUnreturnedVehicles($userId)
    {
        return self::where('user_id', $userId)
            ->whereIn('status', ['approved', 'borrowed'])
            ->exists();
    }

    /**
     * Check if user has pending loan requests (awaiting approval)
     */
    public static function userHasPendingLoan($userId)
    {
        return self::where('user_id', $userId)
            ->where('status', 'pending')
            ->exists();
    }

    /**
     * Get user's unreturned vehicles
     */
    public static function getUserUnreturnedVehicles($userId)
    {
        return self::where('user_id', $userId)
            ->whereIn('status', ['approved', 'borrowed'])
            ->with(['vehicle', 'branch'])
            ->get();
    }

    /**
     * Get user's pending loan requests
     */
    public static function getUserPendingLoans($userId)
    {
        return self::where('user_id', $userId)
            ->where('status', 'pending')
            ->with(['vehicle', 'branch'])
            ->get();
    }

    /**
     * Get overdue vehicles in branch
     */
    public static function getOverdueVehiclesInBranch($branchId)
    {
        return self::where('branch_id', $branchId)
            ->whereIn('status', ['approved', 'borrowed'])
            ->where('return_date', '<', now())
            ->with(['vehicle', 'user', 'branch'])
            ->get();
    }

    /**
     * Check if loan is overdue
     */
    public function isOverdue()
    {
        return $this->return_date->isPast() && in_array($this->status, ['approved', 'borrowed']);
    }

    /**
     * Get days overdue
     */
    public function getDaysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        return $this->return_date->diffInDays(now());
    }

    /**
     * Scope for overdue loans
     */
    public function scopeOverdue($query)
    {
        return $query->whereIn('status', ['approved', 'borrowed'])
            ->where('return_date', '<', now());
    }

    /**
     * Scope for unreturned loans
     */
    public function scopeUnreturned($query)
    {
        return $query->whereIn('status', ['approved', 'borrowed']);
    }
}
