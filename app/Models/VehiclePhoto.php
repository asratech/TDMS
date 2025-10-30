<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehiclePhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'loan_request_id',
        'loan_return_id',
        'photo_type',
        'photo_path',
        'description',
        'sort_order',
        'is_primary',
        'stage'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Relationships
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function loanRequest()
    {
        return $this->belongsTo(LoanRequest::class);
    }

    public function loanReturn()
    {
        return $this->belongsTo(LoanReturn::class);
    }

    // Accessors
    public function getPhotoUrlAttribute()
    {
        return asset('storage/' . $this->photo_path);
    }

    public function getFullPhotoPathAttribute()
    {
        return storage_path('app/public/' . $this->photo_path);
    }

    // Scopes
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('photo_type', $type);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at');
    }

    // Static methods
    public static function getPhotoTypes()
    {
        return [
            'general' => 'Umum',
            'front' => 'Depan',
            'back' => 'Belakang',
            'left' => 'Samping Kiri',
            'right' => 'Samping Kanan',
            'interior' => 'Interior',
            'engine' => 'Mesin',
            'dashboard' => 'Dashboard',
            'trunk' => 'Bagasi',
            'damage' => 'Kerusakan'
        ];
    }
}
