<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'loan_request_id',
        'type',
        'title',
        'message',
        'data',
        'read_at',
        'is_sent',
        'priority',
        'scheduled_at'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'is_sent' => 'boolean'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    public function scopeOverdue($query)
    {
        return $query->where('type', 'overdue_reminder');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeScheduled($query)
    {
        return $query->whereNotNull('scheduled_at')
                    ->where('scheduled_at', '<=', now());
    }

    // Methods
    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }

    public function markAsSent()
    {
        $this->update(['is_sent' => true]);
    }

    public function isRead()
    {
        return !is_null($this->read_at);
    }

    public function isOverdue()
    {
        return $this->type === 'overdue_reminder';
    }

    public function getDaysOverdueAttribute()
    {
        if ($this->data && isset($this->data['days_overdue'])) {
            return $this->data['days_overdue'];
        }
        return 0;
    }

    public function getPriorityBadgeAttribute()
    {
        $badges = [
            'low' => 'bg-secondary',
            'medium' => 'bg-primary',
            'high' => 'bg-warning',
            'urgent' => 'bg-danger'
        ];

        return $badges[$this->priority] ?? 'bg-secondary';
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    // Static methods for creating notifications
    public static function createOverdueReminder($loanRequest, $daysOverdue)
    {
        $priority = self::calculateOverduePriority($daysOverdue);

        return self::create([
            'user_id' => $loanRequest->user_id,
            'loan_request_id' => $loanRequest->id,
            'type' => 'overdue_reminder',
            'title' => 'Kendaraan Terlambat Dikembalikan',
            'message' => "Kendaraan {$loanRequest->vehicle->vehicle_type} ({$loanRequest->vehicle->license_plate}) sudah terlambat {$daysOverdue} hari. Harap segera kembalikan kendaraan.",
            'data' => [
                'days_overdue' => $daysOverdue,
                'vehicle_type' => $loanRequest->vehicle->vehicle_type,
                'license_plate' => $loanRequest->vehicle->license_plate,
                'return_date' => $loanRequest->return_date->format('Y-m-d'),
                'transaction_number' => $loanRequest->transaction_number
            ],
            'priority' => $priority
        ]);
    }

    public static function createReturnReminder($loanRequest, $daysBefore = 1)
    {
        return self::create([
            'user_id' => $loanRequest->user_id,
            'loan_request_id' => $loanRequest->id,
            'type' => 'return_reminder',
            'title' => 'Pengingat Pengembalian Kendaraan',
            'message' => "Kendaraan {$loanRequest->vehicle->vehicle_type} ({$loanRequest->vehicle->license_plate}) harus dikembalikan dalam {$daysBefore} hari.",
            'data' => [
                'days_before' => $daysBefore,
                'vehicle_type' => $loanRequest->vehicle->vehicle_type,
                'license_plate' => $loanRequest->vehicle->license_plate,
                'return_date' => $loanRequest->return_date->format('Y-m-d'),
                'transaction_number' => $loanRequest->transaction_number
            ],
            'priority' => 'medium',
            'scheduled_at' => $loanRequest->return_date->subDays($daysBefore)
        ]);
    }

    private static function calculateOverduePriority($daysOverdue)
    {
        if ($daysOverdue >= 7) {
            return 'urgent';
        } elseif ($daysOverdue >= 3) {
            return 'high';
        } elseif ($daysOverdue >= 1) {
            return 'medium';
        }
        return 'low';
    }
}
