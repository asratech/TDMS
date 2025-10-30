@extends('layouts.sneat')

@section('title', 'Backup & Restore Database - Peminjaman Test Drive')

@push('styles')
<style>
.backup-card {
    transition: all 0.3s ease;
    border: 1px solid #e3e6f0;
}

.backup-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.backup-status {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.backup-status.success {
    background-color: #d4edda;
    color: #155724;
}

.backup-status.warning {
    background-color: #fff3cd;
    color: #856404;
}

.backup-actions .btn {
    margin: 2px;
}

.database-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    padding: 20px;
}

.database-info .info-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.database-info .info-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.upload-area {
    border: 2px dashed #d1d3e2;
    border-radius: 10px;
    padding: 40px;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.upload-area:hover {
    border-color: #667eea;
    background-color: #f8f9fc;
}

.upload-area.dragover {
    border-color: #667eea;
    background-color: #e7e9fd;
}

.backup-empty {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.backup-empty i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .backup-actions {
        text-align: center;
    }
    
    .backup-actions .btn {
        margin: 5px 2px;
        width: 100%;
        max-width: 200px;
    }
}
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <i class="fas fa-database me-2"></i>Backup & Restore Database
                    </h4>
                    <p class="text-muted mb-0">Kelola backup dan restore database sistem</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary" onclick="createBackup()">
                        <i class="fas fa-plus me-1"></i>
                        Buat Backup Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(!$mysqldumpAvailable)
        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Info:</strong> mysqldump tidak tersedia di sistem ini. Sistem akan menggunakan PHP method sebagai alternatif untuk backup database.
        </div>
    @endif

    <div class="row">
        <!-- Database Info -->
        <div class="col-md-4 mb-4">
            <div class="database-info">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle me-2"></i>Informasi Database
                </h5>
                <div class="info-item">
                    <span>Database:</span>
                    <strong>{{ $databaseInfo['database'] }}</strong>
                </div>
                <div class="info-item">
                    <span>Jumlah Tabel:</span>
                    <strong>{{ $databaseInfo['tables_count'] }}</strong>
                </div>
                <div class="info-item">
                    <span>Ukuran:</span>
                    <strong>{{ $databaseInfo['size'] }}</strong>
                </div>
                <div class="info-item">
                    <span>Total Backup:</span>
                    <strong id="total-backups">{{ count($backups) }}</strong>
                </div>
            </div>
        </div>

        <!-- Upload Restore -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-upload me-2"></i>Upload & Restore Backup
                    </h5>
                </div>
                <div class="card-body">
                    <div class="upload-area" onclick="document.getElementById('backup-file').click()">
                        <i class="fas fa-cloud-upload-alt fa-3x mb-3 text-primary"></i>
                        <h6>Klik atau drag file backup (.sql) ke sini</h6>
                        <p class="text-muted mb-0">Maksimal ukuran file: 100MB</p>
                        <input type="file" id="backup-file" accept=".sql" style="display: none;" onchange="uploadBackup(this)">
                    </div>
                    
                    @if(auth()->user()->role !== 'admin')
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-shield-alt me-2"></i>
                            Hanya admin yang dapat melakukan restore database.
                        </div>
                    @else
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Tips:</strong> Sistem mendukung dua method backup:
                            <br>• <strong>mysqldump</strong> - Method standar (lebih cepat)
                            <br>• <strong>PHP method</strong> - Fallback jika mysqldump tidak tersedia
                            <br>Kedua method menghasilkan file .sql yang kompatibel.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Backups List -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Daftar Backup
            </h5>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="refreshBackupsList()">
                <i class="fas fa-sync-alt me-1"></i>
                Refresh
            </button>
        </div>
        <div class="card-body">
            <div id="backups-container">
                @if(count($backups) > 0)
                    <div class="row" id="backups-list">
                        @foreach($backups as $backup)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card backup-card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">
                                                <i class="fas fa-file-archive me-1"></i>
                                                {{ $backup['filename'] }}
                                            </h6>
                                            <span class="backup-status success">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        </div>
                                        
                                        <p class="card-text text-muted small mb-2">
                                            {{ $backup['description'] ?? 'Manual backup' }}
                                        </p>
                                        
                                        <div class="backup-info small text-muted mb-3">
                                            <div><i class="fas fa-calendar me-1"></i> {{ $backup['created_at_formatted'] ?? $backup['created_at'] }}</div>
                                            <div><i class="fas fa-weight me-1"></i> {{ $backup['size'] }}</div>
                                            @if(isset($backup['created_by']))
                                                <div><i class="fas fa-user me-1"></i> {{ $backup['created_by'] }}</div>
                                            @endif
                                            @if(isset($backup['method']))
                                                <div><i class="fas fa-cog me-1"></i> Method: {{ $backup['method'] }}</div>
                                            @endif
                                        </div>
                                        
                                        <div class="backup-actions">
                                            <button type="button" class="btn btn-outline-primary btn-sm" 
                                                    onclick="downloadBackup('{{ $backup['filename'] }}')">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            
                                            @if(auth()->user()->role === 'admin')
                                                <button type="button" class="btn btn-outline-success btn-sm" 
                                                        onclick="restoreBackup('{{ $backup['filename'] }}')">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            @endif
                                            
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteBackup('{{ $backup['filename'] }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="backup-empty">
                        <i class="fas fa-database"></i>
                        <h5>Belum Ada Backup</h5>
                        <p>Belum ada backup database yang tersedia. Klik "Buat Backup Baru" untuk membuat backup pertama.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h6 id="loading-text">Memproses...</h6>
                <p class="text-muted mb-0" id="loading-subtitle">Mohon tunggu sebentar</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Show loading modal
function showLoading(text = 'Memproses...', subtitle = 'Mohon tunggu sebentar') {
    document.getElementById('loading-text').textContent = text;
    document.getElementById('loading-subtitle').textContent = subtitle;
    new bootstrap.Modal(document.getElementById('loadingModal')).show();
}

// Hide loading modal
function hideLoading() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('loadingModal'));
    if (modal) {
        modal.hide();
    }
}

// Create backup
function createBackup() {
    const description = prompt('Masukkan deskripsi backup (opsional):');
    
    if (description === null) {
        return; // User cancelled
    }
    
    showLoading('Membuat Backup...', 'Proses ini mungkin memakan waktu beberapa menit');
    
    fetch('{{ route("master.database-backup.create") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            description: description
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        
        if (data.success) {
            showAlert('success', data.message);
            refreshBackupsList();
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('danger', 'Terjadi kesalahan: ' + error.message);
    });
}

// Restore backup
function restoreBackup(filename) {
    if (!confirm('⚠️ PERINGATAN!\n\nRestore akan mengganti seluruh data database dengan data dari backup.\nSemua data saat ini akan hilang!\n\nApakah Anda yakin ingin melanjutkan?')) {
        return;
    }
    
    if (!confirm('Konfirmasi sekali lagi:\nAnda akan melakukan restore database dari backup: ' + filename + '\n\nLanjutkan?')) {
        return;
    }
    
    showLoading('Melakukan Restore...', 'JANGAN tutup halaman ini!');
    
    fetch('{{ route("master.database-backup.restore") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            filename: filename
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        
        if (data.success) {
            showAlert('success', data.message);
            // Refresh page after successful restore
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('danger', 'Terjadi kesalahan: ' + error.message);
    });
}

// Delete backup
function deleteBackup(filename) {
    if (!confirm('Apakah Anda yakin ingin menghapus backup: ' + filename + '?')) {
        return;
    }
    
    showLoading('Menghapus Backup...', 'Mohon tunggu sebentar');
    
    fetch('{{ route("master.database-backup.delete") }}', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            filename: filename
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        
        if (data.success) {
            showAlert('success', data.message);
            refreshBackupsList();
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('danger', 'Terjadi kesalahan: ' + error.message);
    });
}

// Download backup
function downloadBackup(filename) {
    window.open('{{ route("master.database-backup.download") }}?filename=' + encodeURIComponent(filename), '_blank');
}

// Upload backup
function uploadBackup(input) {
    const file = input.files[0];
    
    if (!file) {
        return;
    }
    
    if (!file.name.endsWith('.sql')) {
        showAlert('danger', 'File harus berformat .sql');
        input.value = '';
        return;
    }
    
    if (!confirm('⚠️ PERINGATAN!\n\nUpload dan restore akan mengganti seluruh data database!\nSemua data saat ini akan hilang!\n\nApakah Anda yakin ingin melanjutkan?')) {
        input.value = '';
        return;
    }
    
    const formData = new FormData();
    formData.append('backup_file', file);
    
    showLoading('Mengupload & Restore...', 'JANGAN tutup halaman ini!');
    
    fetch('{{ route("master.database-backup.upload") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        input.value = '';
        
        if (data.success) {
            showAlert('success', data.message);
            // Refresh page after successful restore
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        hideLoading();
        input.value = '';
        showAlert('danger', 'Terjadi kesalahan: ' + error.message);
    });
}

// Refresh backups list
function refreshBackupsList() {
    showLoading('Memuat Data...', 'Mengambil daftar backup terbaru');
    
    fetch('{{ route("master.database-backup.list") }}')
    .then(response => response.json())
    .then(data => {
        hideLoading();
        
        if (data.success) {
            // Update total backups
            document.getElementById('total-backups').textContent = data.backups.length;
            
            // Update backups list
            const container = document.getElementById('backups-container');
            if (data.backups.length > 0) {
                let html = '<div class="row" id="backups-list">';
                
                data.backups.forEach(backup => {
                    html += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card backup-card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-file-archive me-1"></i>
                                            ${backup.filename}
                                        </h6>
                                        <span class="backup-status success">
                                            <i class="fas fa-check"></i>
                                        </span>
                                    </div>
                                    
                                    <p class="card-text text-muted small mb-2">
                                        ${backup.description || 'Manual backup'}
                                    </p>
                                    
                                    <div class="backup-info small text-muted mb-3">
                                        <div><i class="fas fa-calendar me-1"></i> ${backup.created_at_formatted || backup.created_at}</div>
                                        <div><i class="fas fa-weight me-1"></i> ${backup.size}</div>
                                        ${backup.created_by ? `<div><i class="fas fa-user me-1"></i> ${backup.created_by}</div>` : ''}
                                        ${backup.method ? `<div><i class="fas fa-cog me-1"></i> Method: ${backup.method}</div>` : ''}
                                    </div>
                                    
                                    <div class="backup-actions">
                                        <button type="button" class="btn btn-outline-primary btn-sm" 
                                                onclick="downloadBackup('${backup.filename}')">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        
                                        @if(auth()->user()->role === 'admin')
                                            <button type="button" class="btn btn-outline-success btn-sm" 
                                                    onclick="restoreBackup('${backup.filename}')">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        @endif
                                        
                                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                                onclick="deleteBackup('${backup.filename}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = `
                    <div class="backup-empty">
                        <i class="fas fa-database"></i>
                        <h5>Belum Ada Backup</h5>
                        <p>Belum ada backup database yang tersedia. Klik "Buat Backup Baru" untuk membuat backup pertama.</p>
                    </div>
                `;
            }
        } else {
            showAlert('danger', 'Gagal memuat daftar backup');
        }
    })
    .catch(error => {
        hideLoading();
        showAlert('danger', 'Terjadi kesalahan: ' + error.message);
    });
}

// Show alert
function showAlert(type, message) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Insert at the top of content
    const container = document.querySelector('.container-xxl');
    const firstChild = container.firstElementChild;
    const alertDiv = document.createElement('div');
    alertDiv.innerHTML = alertHtml;
    container.insertBefore(alertDiv.firstElementChild, firstChild);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Drag and drop functionality
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.querySelector('.upload-area');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight(e) {
        uploadArea.classList.add('dragover');
    }
    
    function unhighlight(e) {
        uploadArea.classList.remove('dragover');
    }
    
    uploadArea.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            const fileInput = document.getElementById('backup-file');
            fileInput.files = files;
            uploadBackup(fileInput);
        }
    }
});
</script>
@endpush
