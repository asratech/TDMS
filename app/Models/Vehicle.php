<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_type',
        'license_plate',
        'chassis_number',
        'engine_number',
        'color',
        'current_km',
        'status',
        'branch_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'current_km' => 'integer',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function loanRequests()
    {
        return $this->hasMany(LoanRequest::class);
    }

    public function maintenances()
    {
        return $this->hasMany(VehicleMaintenance::class);
    }

    // Maintenance helper methods
    public function getMaintenanceHistory($limit = null)
    {
        $query = $this->maintenances()
                     ->with(['user', 'completedBy', 'branch'])
                     ->orderBy('created_at', 'desc');

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function getCurrentMaintenance()
    {
        return $this->maintenances()
                   ->whereIn('status', ['scheduled', 'in_progress'])
                   ->with(['user', 'completedBy', 'branch'])
                   ->first();
    }

    public function getMaintenanceStatistics()
    {
        $totalMaintenances = $this->maintenances()->count();
        $completedMaintenances = $this->maintenances()->where('status', 'completed')->count();
        $totalCost = $this->maintenances()
                         ->where('status', 'completed')
                         ->sum('actual_cost') ?? 0;

        return [
            'total_maintenances' => $totalMaintenances,
            'completed_maintenances' => $completedMaintenances,
            'total_cost' => $totalCost,
            'average_cost' => $completedMaintenances > 0 ? $totalCost / $completedMaintenances : 0
        ];
    }

    public function getOverdueMaintenances()
    {
        return $this->maintenances()
                   ->where('scheduled_date', '<', now())
                   ->where('status', 'scheduled')
                   ->with(['user', 'branch'])
                   ->get();
    }

    public function photos()
    {
        return $this->hasMany(VehiclePhoto::class)->ordered();
    }

    public function primaryPhoto()
    {
        return $this->hasOne(VehiclePhoto::class)->primary();
    }

    public function isAvailable()
    {
        return $this->status === 'available' && $this->is_active;
    }

    public function isBorrowed()
    {
        return $this->status === 'borrowed';
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('is_active', true);
    }

    // Accessors
    public function getPrimaryPhotoUrlAttribute()
    {
        $primaryPhoto = $this->primaryPhoto;
        if ($primaryPhoto) {
            return $primaryPhoto->photo_url;
        }

        // Fallback to first photo
        $firstPhoto = $this->photos()->first();
        if ($firstPhoto) {
            return $firstPhoto->photo_url;
        }

        // Default placeholder
        return asset('images/vehicle-placeholder.png');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'available' => '<span class="badge bg-success">Ready</span>',
            'borrowed' => '<span class="badge bg-warning">Dipinjam</span>',
            'maintenance' => '<span class="badge bg-danger">Maintenance</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>';
    }

    /**
     * Get current active loan for this vehicle
     */
    public function getCurrentLoan()
    {
        return $this->loanRequests()
            ->whereIn('status', ['approved', 'borrowed'])
            ->with(['user', 'branch'])
            ->first();
    }

    /**
     * Get overdue loans for this vehicle
     */
    public function getOverdueLoans()
    {
        return $this->loanRequests()
            ->whereIn('status', ['approved', 'borrowed'])
            ->where('return_date', '<', now())
            ->with(['user', 'branch'])
            ->get();
    }

    /**
     * Get vehicle statistics
     */
    public function getStatistics()
    {
        return [
            'total_loans' => $this->loanRequests()->count(),
            'completed_loans' => $this->loanRequests()->where('status', 'returned')->count(),
            'pending_loans' => $this->loanRequests()->where('status', 'pending')->count(),
            'active_loans' => $this->loanRequests()->whereIn('status', ['approved', 'borrowed'])->count(),
            'total_distance' => $this->loanRequests()->whereNotNull('distance_traveled')->sum('distance_traveled'),
            'average_distance' => $this->loanRequests()->whereNotNull('distance_traveled')->avg('distance_traveled'),
            'overdue_count' => $this->getOverdueLoans()->count(),
            'last_loan_date' => $this->loanRequests()->latest('loan_date')->value('loan_date'),
            'last_return_date' => $this->loanRequests()->where('status', 'returned')->latest('actual_return_date')->value('actual_return_date'),
        ];
    }

    /**
     * Check if vehicle has overdue loans
     */
    public function hasOverdueLoans()
    {
        return $this->getOverdueLoans()->isNotEmpty();
    }

    /**
     * Get the most recent loan
     */
    public function getLastLoan()
    {
        return $this->loanRequests()
            ->with(['user', 'branch'])
            ->latest('created_at')
            ->first();
    }

    /**
     * Get loan history with pagination
     */
    public function getLoanHistory($perPage = 10)
    {
        return $this->loanRequests()
            ->with(['user', 'branch', 'approver'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
