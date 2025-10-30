<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\MenuPermission;
use App\Models\RoleMenuPermission;
use App\Helpers\MenuPermissionHelper;
use Illuminate\Http\Request;

class MenuPermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = MenuPermission::with('rolePermissions')->orderBy('sort_order')->get();
        $roles = RoleMenuPermission::getRoles();

        return view('master.menu-permissions.index', compact('menus', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.menu-permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'menu_key' => 'required|string|unique:menu_permissions',
            'menu_name' => 'required|string|max:255',
            'menu_icon' => 'nullable|string|max:255',
            'menu_route' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        MenuPermission::create($request->all());

        return redirect()->route('master.menu-permissions.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MenuPermission $menuPermission)
    {
        $menuPermission->load('rolePermissions');
        $roles = RoleMenuPermission::getRoles();

        return view('master.menu-permissions.show', compact('menuPermission', 'roles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuPermission $menuPermission)
    {
        return view('master.menu-permissions.edit', compact('menuPermission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuPermission $menuPermission)
    {
        $request->validate([
            'menu_key' => 'required|string|unique:menu_permissions,menu_key,' . $menuPermission->id,
            'menu_name' => 'required|string|max:255',
            'menu_icon' => 'nullable|string|max:255',
            'menu_route' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $menuPermission->update($request->all());

        return redirect()->route('master.menu-permissions.index')
            ->with('success', 'Menu berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuPermission $menuPermission)
    {
        $menuPermission->rolePermissions()->delete();
        $menuPermission->delete();

        return redirect()->route('master.menu-permissions.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * Update role permissions for a menu
     */
    public function updatePermissions(Request $request, MenuPermission $menuPermission)
    {
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*.role' => 'required|string',
            'permissions.*.can_view' => 'boolean',
            'permissions.*.can_create' => 'boolean',
            'permissions.*.can_edit' => 'boolean',
            'permissions.*.can_delete' => 'boolean',
        ]);

        // Delete existing permissions
        $menuPermission->rolePermissions()->delete();

        // Create new permissions
        foreach ($request->permissions as $permission) {
            if (isset($permission['can_view']) && $permission['can_view']) {
                RoleMenuPermission::create([
                    'menu_permission_id' => $menuPermission->id,
                    'role' => $permission['role'],
                    'can_view' => $permission['can_view'] ?? false,
                    'can_create' => $permission['can_create'] ?? false,
                    'can_edit' => $permission['can_edit'] ?? false,
                    'can_delete' => $permission['can_delete'] ?? false,
                ]);
            }
        }

        return redirect()->route('master.menu-permissions.index')
            ->with('success', 'Permission berhasil diupdate.');
    }

    /**
     * Show simple configuration interface
     */
    public function simpleConfig()
    {
        return view('master.menu-permissions.simple-config');
    }

    /**
     * Save simple configuration
     */
    public function saveConfig(Request $request)
    {
        try {
            $config = $request->input('config');

            // Clear existing permissions
            MenuPermission::truncate();

            // Create new permissions based on config
            foreach ($config as $menuKey => $menu) {
                foreach ($menu['roles'] as $role) {
                    MenuPermission::create([
                        'role' => $role,
                        'menu_name' => $menu['name'],
                        'route_name' => $menuKey, // Use key as route identifier
                        'description' => "Access to {$menu['name']} for {$role} role",
                        'is_active' => true
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Konfigurasi berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
