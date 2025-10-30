<?php

namespace Database\Seeders;

use App\Models\MenuPermission;
use App\Models\RoleMenuPermission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'menu_key' => 'dashboard',
                'menu_name' => 'Dashboard',
                'menu_icon' => 'fas fa-tachometer-alt',
                'menu_route' => 'dashboard',
                'sort_order' => 1,
            ],
            [
                'menu_key' => 'loans',
                'menu_name' => 'Peminjaman',
                'menu_icon' => 'fas fa-file-alt',
                'menu_route' => 'loans.index',
                'sort_order' => 2,
            ],
            [
                'menu_key' => 'approvals',
                'menu_name' => 'Approval',
                'menu_icon' => 'fas fa-check-circle',
                'menu_route' => 'approvals.index',
                'sort_order' => 3,
            ],
            [
                'menu_key' => 'reports',
                'menu_name' => 'Laporan',
                'menu_icon' => 'fas fa-chart-bar',
                'menu_route' => 'reports.index',
                'sort_order' => 4,
            ],
            [
                'menu_key' => 'returns',
                'menu_name' => 'Pengembalian',
                'menu_icon' => 'fas fa-undo',
                'menu_route' => 'returns.index',
                'sort_order' => 5,
            ],
            [
                'menu_key' => 'master_vehicles',
                'menu_name' => 'Master Kendaraan',
                'menu_icon' => 'fas fa-car',
                'menu_route' => 'master.vehicles.index',
                'sort_order' => 6,
            ],
            [
                'menu_key' => 'reports',
                'menu_name' => 'Laporan',
                'menu_icon' => 'fas fa-chart-bar',
                'menu_route' => 'reports.index',
                'sort_order' => 7,
            ],
            [
                'menu_key' => 'master_vehicles',
                'menu_name' => 'Master Kendaraan',
                'menu_icon' => 'fas fa-car',
                'menu_route' => 'master.vehicles.index',
                'sort_order' => 8,
            ],
            [
                'menu_key' => 'master_branches',
                'menu_name' => 'Master Cabang',
                'menu_icon' => 'fas fa-building',
                'menu_route' => 'master.branches.index',
                'sort_order' => 9,
            ],
            [
                'menu_key' => 'master_users',
                'menu_name' => 'Master User',
                'menu_icon' => 'fas fa-users',
                'menu_route' => 'master.users.index',
                'sort_order' => 10,
            ],
            [
                'menu_key' => 'master_configurations',
                'menu_name' => 'Konfigurasi',
                'menu_icon' => 'fas fa-cog',
                'menu_route' => null,
                'sort_order' => 11,
                'parent_id' => null,
            ],
            [
                'menu_key' => 'master_configurations_system',
                'menu_name' => 'Konfigurasi Sistem',
                'menu_icon' => 'fas fa-cogs',
                'menu_route' => 'master.configurations.index',
                'sort_order' => 1,
                'parent_id' => null, // Will be set after parent is created
            ],
            [
                'menu_key' => 'master_notification_templates',
                'menu_name' => 'Template Notifikasi',
                'menu_icon' => 'fas fa-envelope',
                'menu_route' => 'master.notification-templates.index',
                'sort_order' => 9,
            ],
            [
                'menu_key' => 'master_menu_permissions',
                'menu_name' => 'Menu Permission',
                'menu_icon' => 'fas fa-key',
                'menu_route' => 'master.menu-permissions.index',
                'sort_order' => 10,
            ],
        ];

        foreach ($menus as $menuData) {
            $menu = MenuPermission::create($menuData);

            // Set default permissions based on menu type
            $this->setDefaultPermissions($menu);
        }

        // Update parent-child relationships
        $configParent = MenuPermission::where('menu_key', 'master_configurations')->first();
        if ($configParent) {
            MenuPermission::where('menu_key', 'master_configurations_system')
                ->update(['parent_id' => $configParent->id]);
        }
    }

    private function setDefaultPermissions($menu)
    {
        $permissions = [
            'dashboard' => [
                'admin' => ['view' => true],
                'holding' => ['view' => true],
                'branch_manager' => ['view' => true],
                'ga' => ['view' => true],
                'user' => ['view' => true],
            ],
            'loans' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
                'holding' => ['view' => true, 'create' => false, 'edit' => false, 'delete' => false],
                'branch_manager' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => false],
                'ga' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => false],
                'user' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => false],
            ],
            'approvals' => [
                'admin' => ['view' => true, 'create' => false, 'edit' => true, 'delete' => false],
                'holding' => ['view' => true, 'create' => false, 'edit' => true, 'delete' => false],
                'branch_manager' => ['view' => true, 'create' => false, 'edit' => true, 'delete' => false],
                'ga' => ['view' => true, 'create' => false, 'edit' => true, 'delete' => false],
                'user' => ['view' => false],
            ],
            'returns' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
                'holding' => ['view' => true, 'create' => false, 'edit' => false, 'delete' => false],
                'branch_manager' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => false],
                'ga' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => false],
                'user' => ['view' => true, 'create' => true, 'edit' => false, 'delete' => false],
            ],
            'reports' => [
                'admin' => ['view' => true],
                'holding' => ['view' => true],
                'branch_manager' => ['view' => true],
                'ga' => ['view' => true],
                'user' => ['view' => true],
            ],
            // Master data - Admin and Holding only
            'master_vehicles' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
                'holding' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
            ],
            'master_branches' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
                'holding' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
            ],
            'master_users' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
                'holding' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
            ],
            'master_configurations' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
                'holding' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
            ],
            'master_notification_templates' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
                'holding' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
            ],
            'master_menu_permissions' => [
                'admin' => ['view' => true, 'create' => true, 'edit' => true, 'delete' => true],
            ],
        ];

        $menuPermissions = $permissions[$menu->menu_key] ?? [];

        foreach ($menuPermissions as $role => $perms) {
            if (isset($perms['view']) && $perms['view']) {
                RoleMenuPermission::create([
                    'menu_permission_id' => $menu->id,
                    'role' => $role,
                    'can_view' => $perms['view'] ?? false,
                    'can_create' => $perms['create'] ?? false,
                    'can_edit' => $perms['edit'] ?? false,
                    'can_delete' => $perms['delete'] ?? false,
                ]);
            }
        }
    }
}
