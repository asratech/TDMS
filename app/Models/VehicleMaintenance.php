<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleMaintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_number',
        'vehicle_id',
        'user_id',
        'branch_id',
        'type',
        'title',
        'description',
        'problem_description',
        'cost_estimate',
        'actual_cost',
        'vendor_name',
        'vendor_contact',
        'scheduled_date',
        'start_date',
        'completion_date',
        'current_km',
        'status',
        'priority',
        'checklist',
        'parts_used',
        'photos',
        'notes',
        'completion_notes',
        'completed_by',
        'completed_at',
        'is_warranty',
        'warranty_until'
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'start_date' => 'date',
        'completion_date' => 'date',
        'warranty_until' => 'date',
        'completed_at' => 'datetime',
        'checklist' => 'array',
        'parts_used' => 'array',
        'photos' => 'array',
        'cost_estimate' => 'decimal:2',
        'actual_cost' => 'decimal:2',
        'is_warranty' => 'boolean'
    ];

    // Relationships
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['scheduled', 'in_progress']);
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('scheduled_date', '<', now())
                    ->whereIn('status', ['scheduled']);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'scheduled' => '<span class="badge bg-warning">Terjadwal</span>',
            'in_progress' => '<span class="badge bg-info">Sedang Dikerjakan</span>',
            'completed' => '<span class="badge bg-success">Selesai</span>',
            'cancelled' => '<span class="badge bg-danger">Dibatalkan</span>'
        ];

        return $badges[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'scheduled' => '<span class="badge bg-primary">Terjadwal</span>',
            'emergency' => '<span class="badge bg-danger">Darurat</span>',
            'repair' => '<span class="badge bg-warning">Perbaikan</span>',
            'inspection' => '<span class="badge bg-info">Inspeksi</span>'
        ];

        return $badges[$this->type] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    public function getPriorityBadgeAttribute()
    {
        $badges = [
            'low' => '<span class="badge bg-secondary">Rendah</span>',
            'medium' => '<span class="badge bg-primary">Sedang</span>',
            'high' => '<span class="badge bg-warning">Tinggi</span>',
            'urgent' => '<span class="badge bg-danger">Mendesak</span>'
        ];

        return $badges[$this->priority] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    // Helper methods
    public function isOverdue()
    {
        return $this->scheduled_date->isPast() && $this->status === 'scheduled';
    }

    public function getDurationAttribute()
    {
        if ($this->start_date && $this->completion_date) {
            return $this->start_date->diffInDays($this->completion_date) + 1;
        }
        return null;
    }

    // Boot method untuk auto-generate maintenance number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($maintenance) {
            if (empty($maintenance->maintenance_number)) {
                $maintenance->maintenance_number = static::generateMaintenanceNumber();
            }
        });

        // Update vehicle status when maintenance status changes
        static::saved(function ($maintenance) {
            $maintenance->updateVehicleStatus();
        });

        static::deleted(function ($maintenance) {
            $maintenance->updateVehicleStatus();
        });
    }

    public static function generateMaintenanceNumber()
    {
        $prefix = 'MNT';
        $date = now()->format('Ymd');
        $lastMaintenance = static::whereDate('created_at', now())
                                ->orderBy('id', 'desc')
                                ->first();

        $sequence = $lastMaintenance ?
                   (int) substr($lastMaintenance->maintenance_number, -3) + 1 : 1;

        return $prefix . $date . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    public function updateVehicleStatus()
    {
        $vehicle = $this->vehicle;

        // Check if vehicle has active maintenance
        $hasActiveMaintenance = $vehicle->maintenances()
                                       ->whereIn('status', ['scheduled', 'in_progress'])
                                       ->exists();

        // Update vehicle status
        if ($hasActiveMaintenance) {
            $vehicle->update(['status' => 'maintenance']);
        } else {
            // Check if vehicle has active loans
            $hasActiveLoan = $vehicle->loanRequests()
                                   ->whereIn('status', ['approved', 'borrowed'])
                                   ->exists();

            if ($hasActiveLoan) {
                $vehicle->update(['status' => 'borrowed']);
            } else {
                $vehicle->update(['status' => 'available']);
            }
        }
    }
}
