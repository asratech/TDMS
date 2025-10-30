<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuPermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_key',
        'menu_name',
        'menu_icon',
        'menu_route',
        'sort_order',
        'parent_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function rolePermissions()
    {
        return $this->hasMany(RoleMenuPermission::class);
    }

    public function getPermissionForRole($role)
    {
        return $this->rolePermissions()->where('role', $role)->first();
    }

    public function parent()
    {
        return $this->belongsTo(MenuPermission::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(MenuPermission::class, 'parent_id')->orderBy('sort_order');
    }
}
