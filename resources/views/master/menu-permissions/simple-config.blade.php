@extends('layouts.sneat')

@section('title', 'Konfigurasi Menu Permissions')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Master /</span> Konfigurasi Menu Permissions
        </h4>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success" id="saveConfig">
                <i class="bx bx-save me-2"></i>Simpan Konfigurasi
            </button>
            <button type="button" class="btn btn-info" id="resetConfig">
                <i class="bx bx-refresh me-2"></i>Reset ke Default
            </button>
        </div>
    </div>

    {{-- Role Information --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <i class="bx bx-shield-quarter text-danger" style="font-size: 2rem;"></i>
                    <h5 class="card-title text-danger mt-2">Administrator</h5>
                    <p class="card-text small">Full system access - dapat mengakses semua fitur</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <i class="bx bx-shield-alt-2 text-warning" style="font-size: 2rem;"></i>
                    <h5 class="card-title text-warning mt-2">Holding</h5>
                    <p class="card-text small">Management access - laporan dan monitoring</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-body text-center">
                    <i class="bx bx-shield text-info" style="font-size: 2rem;"></i>
                    <h5 class="card-title text-info mt-2">User</h5>
                    <p class="card-text small">Basic access - operasional harian</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Configuration --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="bx bx-menu me-2"></i>
                Konfigurasi Akses Menu
            </h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bx bx-info-circle me-2"></i>
                <strong>Petunjuk:</strong> Centang checkbox untuk memberikan akses menu kepada role tertentu. 
                Perubahan akan disimpan ke database setelah klik "Simpan Konfigurasi".
            </div>

            <form id="menuConfigForm">
                @csrf
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40%;">Menu</th>
                                <th class="text-center" style="width: 15%;">
                                    <span class="badge bg-danger">Admin</span>
                                </th>
                                <th class="text-center" style="width: 15%;">
                                    <span class="badge bg-warning">Holding</span>
                                </th>
                                <th class="text-center" style="width: 15%;">
                                    <span class="badge bg-info">User</span>
                                </th>
                                <th style="width: 15%;">Section</th>
                            </tr>
                        </thead>
                        <tbody id="menuConfigTable">
                            {{-- Will be populated by JavaScript --}}
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="bx bx-zap me-2"></i>Quick Actions
                    </h6>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="toggleAllForRole('admin')">
                            Toggle All Admin
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="toggleAllForRole('holding')">
                            Toggle All Holding
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="toggleAllForRole('user')">
                            Toggle All User
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="bx bx-layer me-2"></i>Presets
                    </h6>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="applyPreset('basic')">
                            Basic Setup
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyPreset('full')">
                            Full Access
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="applyPreset('minimal')">
                            Minimal Access
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="bx bx-info-circle me-2"></i>Status
                    </h6>
                    <div id="configStatus">
                        <span class="badge bg-secondary">Belum ada perubahan</span>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            Terakhir disimpan: <span id="lastSaved">-</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Menu configuration data
    const menuConfig = {
        'dashboard': { name: 'Dashboard', icon: 'bx-home-circle', section: 'Main', roles: ['admin', 'holding', 'user'] },
        'loans': { name: 'Peminjaman Kendaraan', icon: 'bx-car', section: 'Main', roles: ['admin', 'holding', 'user'] },
        'returns': { name: 'Pengembalian Kendaraan', icon: 'bx-undo', section: 'Main', roles: ['admin', 'holding', 'user'] },
        'maintenances': { name: 'Maintenance Kendaraan', icon: 'bx-wrench', section: 'Main', roles: ['admin', 'holding', 'user'] },
        'notifications': { name: 'Notifikasi', icon: 'bx-bell', section: 'Main', roles: ['admin', 'holding', 'user'] },
        'reports': { name: 'Laporan', icon: 'bx-bar-chart', section: 'Main', roles: ['admin', 'holding'] },
        'master_vehicles': { name: 'Master Kendaraan', icon: 'bx-car', section: 'Master Data', roles: ['admin', 'holding'] },
        'master_branches': { name: 'Master Cabang', icon: 'bx-building', section: 'Master Data', roles: ['admin', 'holding'] },
        'users': { name: 'Manajemen User', icon: 'bx-user', section: 'Admin', roles: ['admin'] },
        'configurations': { name: 'Konfigurasi', icon: 'bx-cog', section: 'Admin', roles: ['admin'] },
        'menu_permissions': { name: 'Menu Permissions', icon: 'bx-shield', section: 'Admin', roles: ['admin'] }
    };

    // Populate table
    function populateTable() {
        const tbody = document.getElementById('menuConfigTable');
        tbody.innerHTML = '';

        // Group by section
        const sections = {};
        Object.keys(menuConfig).forEach(key => {
            const menu = menuConfig[key];
            const section = menu.section || 'Main';
            if (!sections[section]) sections[section] = [];
            sections[section].push({ key, ...menu });
        });

        // Render sections
        Object.keys(sections).forEach(sectionName => {
            // Section header
            const sectionRow = document.createElement('tr');
            sectionRow.className = 'table-secondary';
            sectionRow.innerHTML = `
                <td colspan="5" class="fw-bold">
                    <i class="bx bx-folder me-2"></i>${sectionName}
                </td>
            `;
            tbody.appendChild(sectionRow);

            // Menu items
            sections[sectionName].forEach(menu => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>
                        <i class="bx ${menu.icon} me-2"></i>
                        <strong>${menu.name}</strong>
                    </td>
                    <td class="text-center">
                        <div class="form-check d-flex justify-content-center">
                            <input class="form-check-input" type="checkbox" 
                                   id="admin_${menu.key}" 
                                   data-menu="${menu.key}" 
                                   data-role="admin"
                                   ${menu.roles.includes('admin') ? 'checked' : ''}>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="form-check d-flex justify-content-center">
                            <input class="form-check-input" type="checkbox" 
                                   id="holding_${menu.key}" 
                                   data-menu="${menu.key}" 
                                   data-role="holding"
                                   ${menu.roles.includes('holding') ? 'checked' : ''}>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="form-check d-flex justify-content-center">
                            <input class="form-check-input" type="checkbox" 
                                   id="user_${menu.key}" 
                                   data-menu="${menu.key}" 
                                   data-role="user"
                                   ${menu.roles.includes('user') ? 'checked' : ''}>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">${menu.section}</span>
                    </td>
                `;
                tbody.appendChild(row);
            });
        });

        // Add change listeners
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateConfigStatus();
            });
        });
    }

    // Update status
    function updateConfigStatus() {
        const status = document.getElementById('configStatus');
        status.innerHTML = '<span class="badge bg-warning">Ada perubahan belum disimpan</span>';
    }

    // Toggle all for role
    window.toggleAllForRole = function(role) {
        const checkboxes = document.querySelectorAll(`input[data-role="${role}"]`);
        const allChecked = Array.from(checkboxes).every(cb => cb.checked);
        
        checkboxes.forEach(cb => {
            cb.checked = !allChecked;
        });
        
        updateConfigStatus();
    };

    // Apply presets
    window.applyPreset = function(preset) {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        
        checkboxes.forEach(cb => {
            const role = cb.dataset.role;
            const menu = cb.dataset.menu;
            
            switch(preset) {
                case 'basic':
                    cb.checked = (role === 'admin') || 
                                (role === 'holding' && ['dashboard', 'reports'].includes(menu)) ||
                                (role === 'user' && ['dashboard', 'loans', 'returns'].includes(menu));
                    break;
                case 'full':
                    cb.checked = true;
                    break;
                case 'minimal':
                    cb.checked = (role === 'admin' && menu === 'dashboard') ||
                                (role === 'holding' && menu === 'dashboard') ||
                                (role === 'user' && menu === 'dashboard');
                    break;
            }
        });
        
        updateConfigStatus();
    };

    // Save configuration
    document.getElementById('saveConfig').addEventListener('click', function() {
        const config = {};
        
        // Collect current configuration
        Object.keys(menuConfig).forEach(menuKey => {
            config[menuKey] = {
                ...menuConfig[menuKey],
                roles: []
            };
            
            ['admin', 'holding', 'user'].forEach(role => {
                const checkbox = document.querySelector(`input[data-menu="${menuKey}"][data-role="${role}"]`);
                if (checkbox && checkbox.checked) {
                    config[menuKey].roles.push(role);
                }
            });
        });

        // Save to server
        fetch('{{ route("master.menu-permissions.save-config") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ config: config })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('configStatus').innerHTML = '<span class="badge bg-success">Konfigurasi berhasil disimpan</span>';
                document.getElementById('lastSaved').textContent = new Date().toLocaleString();
                
                // Show success message
                alert('Konfigurasi menu permissions berhasil disimpan!');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi error saat menyimpan konfigurasi');
        });
    });

    // Reset configuration
    document.getElementById('resetConfig').addEventListener('click', function() {
        if (confirm('Yakin ingin reset ke konfigurasi default?')) {
            populateTable();
            document.getElementById('configStatus').innerHTML = '<span class="badge bg-secondary">Reset ke default</span>';
        }
    });

    // Initialize
    populateTable();
});
</script>

<style>
.form-check-input:checked {
    background-color: #28a745;
    border-color: #28a745;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
</style>
@endsection
