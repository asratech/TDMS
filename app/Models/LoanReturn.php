<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_request_id',
        'actual_return_date',
        'final_km',
        'km_difference',
        'condition_notes',
        'status',
        'approved_at',
        'approved_by',
        'returned_by'
    ];

    protected $casts = [
        'actual_return_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function returnedBy()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class);
    }

    public function vehiclePhotos()
    {
        return $this->hasMany(VehiclePhoto::class);
    }
}
