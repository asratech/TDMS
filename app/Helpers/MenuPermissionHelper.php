<?php

namespace App\Helpers;

use App\Models\MenuPermission;

class MenuPermissionHelper
{
    /**
     * Simple menu configuration with role-based access
     */
    public static function getMenuConfig()
    {
        return [
            'dashboard' => [
                'name' => 'Dashboard',
                'icon' => 'bx bx-home-circle',
                'route' => 'dashboard',
                'roles' => ['admin', 'holding', 'user'],
                'order' => 1
            ],
            
            'loans' => [
                'name' => 'Peminjaman Kendaraan',
                'icon' => 'bx bx-car',
                'route' => 'loans.index',
                'roles' => ['admin', 'holding', 'user'],
                'order' => 2
            ],
            
            'returns' => [
                'name' => 'Pengembalian Kendaraan',
                'icon' => 'bx bx-undo',
                'route' => 'returns.index',
                'roles' => ['admin', 'holding', 'user'],
                'order' => 3
            ],
            
            'maintenances' => [
                'name' => 'Maintenance Kendaraan',
                'icon' => 'bx bx-wrench',
                'route' => 'maintenances.index',
                'roles' => ['admin', 'holding', 'user'],
                'order' => 4
            ],
            
            'notifications' => [
                'name' => 'Notifikasi',
                'icon' => 'bx bx-bell',
                'route' => 'notifications.index',
                'roles' => ['admin', 'holding', 'user'],
                'order' => 5
            ],
            
            'reports' => [
                'name' => 'Laporan',
                'icon' => 'bx bx-bar-chart',
                'route' => 'reports.index',
                'roles' => ['admin', 'holding'],
                'order' => 6
            ],
            
            // Master Data Section
            'master_vehicles' => [
                'name' => 'Master Kendaraan',
                'icon' => 'bx bx-car',
                'route' => 'master.vehicles.index',
                'roles' => ['admin', 'holding'],
                'order' => 7,
                'section' => 'Master Data'
            ],
            
            'master_branches' => [
                'name' => 'Master Cabang',
                'icon' => 'bx bx-building',
                'route' => 'master.branches.index',
                'roles' => ['admin', 'holding'],
                'order' => 8,
                'section' => 'Master Data'
            ],
            
            // Admin Only Section
            'users' => [
                'name' => 'Manajemen User',
                'icon' => 'bx bx-user',
                'route' => 'users.index',
                'roles' => ['admin'],
                'order' => 9,
                'section' => 'Admin'
            ],
            
            'configurations' => [
                'name' => 'Konfigurasi',
                'icon' => 'bx bx-cog',
                'route' => 'master.configurations.index',
                'roles' => ['admin'],
                'order' => 10,
                'section' => 'Admin'
            ],
            
            'menu_permissions' => [
                'name' => 'Menu Permissions',
                'icon' => 'bx bx-shield',
                'route' => 'master.menu-permissions.index',
                'roles' => ['admin'],
                'order' => 11,
                'section' => 'Admin'
            ]
        ];
    }

    /**
     * Check if user has access to specific menu
     */
    public static function hasAccess($menuKey, $userRole)
    {
        $config = self::getMenuConfig();
        
        if (!isset($config[$menuKey])) {
            return false;
        }
        
        return in_array($userRole, $config[$menuKey]['roles']);
    }

    /**
     * Get menus for specific role
     */
    public static function getMenusForRole($role)
    {
        $config = self::getMenuConfig();
        $menus = [];
        
        foreach ($config as $key => $menu) {
            if (in_array($role, $menu['roles'])) {
                $menus[$key] = $menu;
            }
        }
        
        // Sort by order
        uasort($menus, function($a, $b) {
            return $a['order'] <=> $b['order'];
        });
        
        return $menus;
    }

    /**
     * Get menus grouped by section
     */
    public static function getMenusBySection($role)
    {
        $menus = self::getMenusForRole($role);
        $grouped = [
            'main' => [],
            'sections' => []
        ];
        
        foreach ($menus as $key => $menu) {
            if (isset($menu['section'])) {
                $grouped['sections'][$menu['section']][$key] = $menu;
            } else {
                $grouped['main'][$key] = $menu;
            }
        }
        
        return $grouped;
    }

    /**
     * Sync menu permissions to database (for admin interface)
     */
    public static function syncToDatabase()
    {
        $config = self::getMenuConfig();
        
        // Clear existing permissions
        MenuPermission::truncate();
        
        foreach ($config as $key => $menu) {
            foreach ($menu['roles'] as $role) {
                MenuPermission::create([
                    'role' => $role,
                    'menu_name' => $menu['name'],
                    'route_name' => $menu['route'],
                    'description' => "Access to {$menu['name']} for {$role} role",
                    'is_active' => true
                ]);
            }
        }
    }

    /**
     * Get role hierarchy for permission inheritance
     */
    public static function getRoleHierarchy()
    {
        return [
            'admin' => ['admin', 'holding', 'user'],
            'holding' => ['holding', 'user'],
            'user' => ['user']
        ];
    }

    /**
     * Check if role has permission with inheritance
     */
    public static function hasPermissionWithInheritance($menuKey, $userRole)
    {
        $hierarchy = self::getRoleHierarchy();
        $allowedRoles = $hierarchy[$userRole] ?? [$userRole];
        
        $config = self::getMenuConfig();
        
        if (!isset($config[$menuKey])) {
            return false;
        }
        
        return !empty(array_intersect($allowedRoles, $config[$menuKey]['roles']));
    }

    /**
     * Get simple role configuration
     */
    public static function getRoleConfig()
    {
        return [
            'admin' => [
                'name' => 'Administrator',
                'description' => 'Full system access',
                'color' => 'danger',
                'level' => 1
            ],
            'holding' => [
                'name' => 'Holding',
                'description' => 'Management and reporting access',
                'color' => 'warning',
                'level' => 2
            ],
            'user' => [
                'name' => 'User',
                'description' => 'Basic operational access',
                'color' => 'info',
                'level' => 3
            ]
        ];
    }

    /**
     * Get menu configuration for easy editing
     */
    public static function getEditableConfig()
    {
        $config = self::getMenuConfig();
        $roleConfig = self::getRoleConfig();
        
        $editable = [];
        
        foreach ($config as $key => $menu) {
            $editable[] = [
                'key' => $key,
                'name' => $menu['name'],
                'route' => $menu['route'],
                'icon' => $menu['icon'],
                'section' => $menu['section'] ?? 'Main',
                'order' => $menu['order'],
                'roles' => [
                    'admin' => in_array('admin', $menu['roles']),
                    'holding' => in_array('holding', $menu['roles']),
                    'user' => in_array('user', $menu['roles'])
                ]
            ];
        }
        
        return [
            'menus' => $editable,
            'roles' => $roleConfig
        ];
    }
}
