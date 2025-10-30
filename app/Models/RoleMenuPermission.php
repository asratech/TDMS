<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleMenuPermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'role',
        'menu_permission_id',
        'can_view',
        'can_create',
        'can_edit',
        'can_delete'
    ];

    protected $casts = [
        'can_view' => 'boolean',
        'can_create' => 'boolean',
        'can_edit' => 'boolean',
        'can_delete' => 'boolean',
    ];

    public function menuPermission()
    {
        return $this->belongsTo(MenuPermission::class);
    }

    public static function getRoles()
    {
        return [
            'admin' => 'Administrator',
            'holding' => 'Holding',
            'branch_manager' => 'Branch Manager',
            'ga' => 'GA',
            'user' => 'User'
        ];
    }
}
