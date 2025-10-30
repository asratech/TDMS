@extends('layouts.sneat')

@section('title', 'Konfigurasi Sistem - Peminjaman Test Drive')

@push('styles')
<style>
.list-group-item.active {
    background-color: #e7e9fd;
    border-color: #696cff;
    color: #5a5fe7;
    font-weight: 600;
}

.list-group-item:hover {
    background-color: #f8f9fa;
    transition: all 0.2s ease;
}

.list-group-item.active:hover {
    background-color: #dde0fc;
    color: #5a5fe7;
}

.list-group-item.active .text-muted {
    color: #8b8fd6 !important;
}

.list-group-item.active i {
    color: #5a5fe7 !important;
}

.tab-pane {
    min-height: 500px;
}

.card-header h5 {
    margin-bottom: 0;
}

#auto-save-indicator {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1050;
    display: none;
    max-width: 300px;
}

.form-label {
    font-weight: 600;
    color: #566a7f;
}

.form-text {
    font-size: 0.875rem;
}

.quick-actions .btn {
    border-radius: 6px;
    font-weight: 500;
}

.category-icon {
    width: 20px;
    text-align: center;
}

/* Smooth transitions */
.list-group-item {
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.list-group-item.active {
    border-left: 3px solid #696cff;
    box-shadow: 0 2px 4px rgba(105, 108, 255, 0.1);
}

/* Focus states for accessibility */
.list-group-item:focus {
    outline: 2px solid #696cff;
    outline-offset: -2px;
}

/* Provider selection styling */
.form-check {
    padding: 1rem;
    border: 2px solid #e3e6f0;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
    margin-bottom: 0.5rem;
}

.form-check:hover {
    border-color: #696cff;
    background-color: #f8f9fc;
}

.form-check-input:checked + .form-check-label {
    color: #696cff;
}

/* Device status badges */
.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
}

.badge .fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Alert styling */
.alert-sm {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-cogs me-2"></i>
                    Konfigurasi Sistem
                </h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success" onclick="saveAllConfigurations()">
                        <i class="fas fa-save me-1"></i>
                        Simpan Semua
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form id="configurationForm" action="{{ route('master.configurations.bulk-update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- Vertical Navigation Menu -->
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-list me-2"></i>
                                        Kategori Konfigurasi
                                    </h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="list-group list-group-flush" id="configNav" role="tablist">
                                        @foreach($categories as $categoryKey => $categoryName)
                                            @if(isset($configurations[$categoryKey]) && $configurations[$categoryKey]->count() > 0)
                                                <a class="list-group-item list-group-item-action {{ $loop->first ? 'active' : '' }}"
                                                   id="{{ $categoryKey }}-tab"
                                                   data-bs-toggle="list"
                                                   href="#{{ $categoryKey }}"
                                                   role="tab">
                                                    <div class="d-flex align-items-center">
                                                        @switch($categoryKey)
                                                            @case('company')
                                                                <i class="fas fa-building me-3" style="color: #1976d2;"></i>
                                                                @break
                                                            @case('2fa')
                                                                <i class="fas fa-shield-alt me-3" style="color: #388e3c;"></i>
                                                                @break
                                                            @case('waha')
                                                                <i class="fab fa-whatsapp me-3" style="color: #25d366;"></i>
                                                                @break
                                                            @case('onesender')
                                                                <i class="fab fa-whatsapp me-3" style="color: #128c7e;"></i>
                                                                @break
                                                            @case('email')
                                                                <i class="fas fa-envelope me-3" style="color: #e74c3c;"></i>
                                                                @break
                                                            @case('backup')
                                                                <i class="fas fa-database me-3" style="color: #17a2b8;"></i>
                                                                @break
                                                            @case('notification')
                                                                <i class="fas fa-bell me-3" style="color: #f57c00;"></i>
                                                                @break
                                                            @case('system')
                                                                <i class="fas fa-cog me-3" style="color: #0288d1;"></i>
                                                                @break
                                                            @case('loan')
                                                                <i class="fas fa-car me-3" style="color: #5e35b1;"></i>
                                                                @break
                                                            @case('security')
                                                                <i class="fas fa-lock me-3" style="color: #d32f2f;"></i>
                                                                @break
                                                            @default
                                                                <i class="fas fa-cogs me-3" style="color: #616161;"></i>
                                                        @endswitch
                                                        <div>
                                                            <div class="fw-semibold">{{ $categoryName }}</div>
                                                            <small class="text-muted">{{ $configurations[$categoryKey]->count() }} pengaturan</small>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-bolt me-2"></i>
                                        Aksi Cepat
                                    </h6>
                                </div>
                                <div class="card-body quick-actions">
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-success btn-sm" onclick="saveAllConfigurations()">
                                            <i class="fas fa-save me-1"></i>
                                            Simpan Semua
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetToDefaults()">
                                            <i class="fas fa-undo me-1"></i>
                                            Reset Default
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-sm" onclick="exportConfig()">
                                            <i class="fas fa-download me-1"></i>
                                            Export Config
                                        </button>
                                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="testEmailConfig()">
                                            <i class="fas fa-envelope-open me-1"></i>
                                            Test Email
                                        </button>
                                        <button type="button" class="btn btn-outline-success btn-sm" onclick="testWhatsAppConfig()">
                                            <i class="fab fa-whatsapp me-1"></i>
                                            Test WhatsApp
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-sm" onclick="checkWhatsAppDeviceStatus()">
                                            <i class="fas fa-mobile-alt me-1"></i>
                                            Cek Status Device
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="toggleTemplateSection()">
                                            <i class="fas fa-file-alt me-1"></i>
                                            Template Pesan
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="testSmtpConfig()">
                                            <i class="fas fa-envelope me-1"></i>
                                            Test SMTP
                                        </button>
                                    </div>

                                    <hr class="my-3">

                                    <!-- Danger Zone -->
                                    <div class="text-center mb-3">
                                        <h6 class="text-danger mb-2">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            Danger Zone
                                        </h6>
                                        <a href="{{ route('admin.database-reset.index') }}" class="btn btn-danger btn-sm w-100">
                                            <i class="fas fa-database me-1"></i>
                                            Reset Database Transaksi
                                        </a>
                                        <small class="text-muted d-block mt-1">
                                            Hapus semua data transaksi
                                        </small>
                                    </div>

                                    <hr class="my-3">

                                    <div class="text-center">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Perubahan akan tersimpan setelah klik "Simpan Semua"
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-shield-alt me-1"></i>
                                            Field kosong akan disimpan sebagai string kosong (aman untuk database)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="col-md-9">
                            <div class="tab-content" id="configTabContent">
                                @foreach($categories as $categoryKey => $categoryName)
                                    @if(isset($configurations[$categoryKey]) && $configurations[$categoryKey]->count() > 0)
                                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                             id="{{ $categoryKey }}"
                                             role="tabpanel">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">
                                                        @switch($categoryKey)
                                                            @case('company')
                                                                <i class="fas fa-building me-2" style="color: #1976d2;"></i>
                                                                @break
                                                            @case('2fa')
                                                                <i class="fas fa-shield-alt me-2" style="color: #388e3c;"></i>
                                                                @break
                                                            @case('waha')
                                                                <i class="fab fa-whatsapp me-2" style="color: #25d366;"></i>
                                                                @break
                                                            @case('onesender')
                                                                <i class="fab fa-whatsapp me-2" style="color: #128c7e;"></i>
                                                                @break
                                                            @case('email')
                                                                <i class="fas fa-envelope me-2" style="color: #e74c3c;"></i>
                                                                @break
                                                            @case('backup')
                                                                <i class="fas fa-database me-2" style="color: #17a2b8;"></i>
                                                                @break
                                                            @case('notification')
                                                                <i class="fas fa-bell me-2" style="color: #f57c00;"></i>
                                                                @break
                                                            @case('system')
                                                                <i class="fas fa-cog me-2" style="color: #0288d1;"></i>
                                                                @break
                                                            @case('loan')
                                                                <i class="fas fa-car me-2" style="color: #5e35b1;"></i>
                                                                @break
                                                            @case('security')
                                                                <i class="fas fa-lock me-2" style="color: #d32f2f;"></i>
                                                                @break
                                                            @default
                                                                <i class="fas fa-cogs me-2" style="color: #616161;"></i>
                                                        @endswitch
                                                        {{ $categoryName }}
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    @foreach($configurations[$categoryKey] as $config)
                                                        @php
                                                            // Skip only status fields and provider selection from main UI
                                                            $skipConfigs = [
                                                                'onesender_device_status',
                                                                'whatsapp_last_test',
                                                                'whatsapp_provider'
                                                            ];
                                                        @endphp

                                                        @if(!in_array($config->key, $skipConfigs))
                                                            <div class="mb-3">
                                                                <label for="{{ $config->key }}" class="form-label">
                                                                    {{ $config->description }}
                                                                    @if(in_array($config->key, ['two_factor_enabled', 'waha_enabled', 'onesender_enabled', 'company_name']))
                                                                        <span class="text-danger">*</span>
                                                                    @endif
                                                                </label>

                                                                @switch($config->type)
                                                                    @case('boolean')
                                                                        <select class="form-select" name="configurations[{{ $config->key }}]" id="{{ $config->key }}">
                                                                            <option value="true" {{ in_array($config->value, ['true', '1', '1', 'true']) ? 'selected' : '' }}>Ya / Aktif</option>
                                                                            <option value="false" {{ !in_array($config->value, ['true', '1', 'true']) ? 'selected' : '' }}>Tidak / Nonaktif</option>
                                                                        </select>
                                                                        @break

                                                                    @case('number')
                                                                        <input type="number" class="form-control"
                                                                               name="configurations[{{ $config->key }}]"
                                                                               id="{{ $config->key }}"
                                                                               value="{{ $config->value ?? '' }}"
                                                                               min="0"
                                                                               @if(in_array($config->key, ['mail_port', 'security_session_timeout', 'security_max_login_attempts']))
                                                                                   max="65535"
                                                                               @elseif(in_array($config->key, ['two_factor_code_length']))
                                                                                   max="10"
                                                                               @elseif(in_array($config->key, ['two_factor_expiry_minutes']))
                                                                                   max="60"
                                                                               @endif>
                                                                        @break

                                                                    @case('email')
                                                                        <input type="email" class="form-control"
                                                                               name="configurations[{{ $config->key }}]"
                                                                               id="{{ $config->key }}"
                                                                               value="{{ $config->value ?? '' }}"
                                                                               placeholder="contoh@domain.com">
                                                                        @break

                                                                    @case('tel')
                                                                        <input type="tel" class="form-control"
                                                                               name="configurations[{{ $config->key }}]"
                                                                               id="{{ $config->key }}"
                                                                               value="{{ $config->value ?? '' }}"
                                                                               placeholder="+62 21 1234 5678">
                                                                        @break

                                                                    @case('textarea')
                                                                        <textarea class="form-control"
                                                                                  name="configurations[{{ $config->key }}]"
                                                                                  id="{{ $config->key }}"
                                                                                  rows="3"
                                                                                  placeholder="Masukkan alamat lengkap...">{{ $config->value ?? '' }}</textarea>
                                                                        @break

                                                                    @case('json')
                                                                        <textarea class="form-control"
                                                                                  name="configurations[{{ $config->key }}]"
                                                                                  id="{{ $config->key }}"
                                                                                  rows="3"
                                                                                  placeholder='["item1","item2"]'>{{ $config->value ?? '' }}</textarea>
                                                                        <small class="form-text text-muted">Format JSON array, contoh: ["whatsapp","email"]</small>
                                                                        @break

                                                                    @case('file')
                                                                        @if($config->key === 'company_logo')
                                                                            <input type="file" class="form-control"
                                                                                   name="company_logo"
                                                                                   id="{{ $config->key }}"
                                                                                   accept="image/*">
                                                                            @if($config->value)
                                                                                <div class="mt-2">
                                                                                    <img src="{{ asset('storage/' . $config->value) }}"
                                                                                         alt="Company Logo"
                                                                                         class="img-thumbnail"
                                                                                         style="max-height: 100px;">
                                                                                </div>
                                                                            @endif
                                                                        @endif
                                                                        @break

                                                                    @case('url')
                                                                        <input type="url" class="form-control"
                                                                               name="configurations[{{ $config->key }}]"
                                                                               id="{{ $config->key }}"
                                                                               value="{{ $config->value ?? '' }}"
                                                                               placeholder="https://example.com">
                                                                        @break

                                                                    @default
                                                                        <input type="text" class="form-control"
                                                                               name="configurations[{{ $config->key }}]"
                                                                               id="{{ $config->key }}"
                                                                               value="{{ $config->value ?? '' }}">
                                                                @endswitch

                                                                @if($config->key === 'two_factor_enabled')
                                                                    <div class="form-text">
                                                                        <i class="fas fa-info-circle me-1"></i>
                                                                        Mengaktifkan autentikasi 2 faktor akan meningkatkan keamanan sistem.
                                                                    </div>
                                                                @elseif($config->key === 'waha_enabled')
                                                                    <div class="form-text">
                                                                        <i class="fas fa-info-circle me-1"></i>
                                                                        Pastikan WAHA API server sudah berjalan sebelum mengaktifkan.
                                                                    </div>
                                                                @elseif($config->key === 'mail_host')
                                                                    <div class="form-text">
                                                                        <i class="fas fa-info-circle me-1"></i>
                                                                        Contoh: smtp.gmail.com, smtp.office365.com, mail.domain.com
                                                                    </div>
                                                                @elseif($config->key === 'mail_port')
                                                                    <div class="form-text">
                                                                        <i class="fas fa-info-circle me-1"></i>
                                                                        Port umum: 587 (TLS), 465 (SSL), 25 (tanpa enkripsi)
                                                                    </div>
                                                                @elseif($config->key === 'company_logo')
                                                                    <div class="form-text">
                                                                        Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Auto-save indicator -->
<div id="auto-save-indicator" class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    <span id="auto-save-message">Konfigurasi berhasil disimpan!</span>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endsection

@push('scripts')
<script>
// Save all configurations
function saveAllConfigurations() {
    const form = document.getElementById('configurationForm');
    const submitBtn = document.querySelector('button[onclick="saveAllConfigurations()"]');

    // Show loading state
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';

    // Submit form
    form.submit();
}

// Reset to defaults
function resetToDefaults() {
    if (confirm('Apakah Anda yakin ingin mereset semua konfigurasi ke nilai default?')) {
        // Implementation for reset
        alert('Fitur reset akan diimplementasikan');
    }
}

// Export configuration
function exportConfig() {
    alert('Fitur export akan diimplementasikan');
}

// Test email configuration
function testEmailConfig() {
    alert('Fitur test email akan diimplementasikan');
}

function testWhatsAppConfig() {
    Swal.fire({
        title: 'Kirim Test WhatsApp',
        text: 'Masukkan nomor telepon tujuan (format internasional, cth: 6281234567890)',
        input: 'text',
        inputValue: '{{ App\Models\Configuration::getValue("company_phone", "") }}',
        showCancelButton: true,
        confirmButtonText: 'Kirim',
        cancelButtonText: 'Batal',
        showLoaderOnConfirm: true,
        preConfirm: (phone) => {
            if (!phone) {
                Swal.showValidationMessage('Nomor telepon tidak boleh kosong');
                return;
            }
            return fetch('{{ route("master.configurations.test-whatsapp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ test_phone: phone })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw new Error(err.message || 'Gagal mengirim test WhatsApp') });
                }
                return response.json();
            })
            .catch(error => {
                Swal.showValidationMessage(`Request failed: ${error}`)
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Berhasil!',
                text: result.value.message,
                icon: 'success',
                timer: 3000
            });
        }
    });
}

function checkWhatsAppDeviceStatus() {
    Swal.fire({
        title: 'Cek Status WhatsApp',
        html: 'Mengambil status provider dan device...',
        didOpen: () => {
            Swal.showLoading();
            // First, get the general status
            fetch('{{ route("master.configurations.whatsapp-status") }}')
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        throw new Error(data.message || 'Gagal mengambil status.');
                    }
                    let status = data.status;
                    let provider = status.active_provider || 'N/A';
                    let onesenderStatus = status.providers.onesender.status.status || status.providers.onesender.status;
                    let wahaStatus = status.providers.waha.status.status || status.providers.waha.status;

                    let html = `
                        <div style="text-align: left; padding: 0 1rem;">
                            <p><strong>Provider Aktif:</strong> <span class="badge bg-primary">${provider.toUpperCase()}</span></p>
                            <hr>
                            <h6><i class="fab fa-whatsapp me-2"></i>Status Provider</h6>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Onesender
                                    <span class="badge bg-${status.providers.onesender.enabled ? 'success' : 'secondary'}">${status.providers.onesender.enabled ? 'Enabled' : 'Disabled'}</span>
                                    <span class="badge bg-info">${onesenderStatus}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    WAHA
                                    <span class="badge bg-${status.providers.waha.enabled ? 'success' : 'secondary'}">${status.providers.waha.enabled ? 'Enabled' : 'Disabled'}</span>
                                    <span class="badge bg-info">${wahaStatus}</span>
                                </li>
                            </ul>
                            <hr>
                            <p><strong>Test Koneksi Provider Aktif...</strong></p>
                        </div>`;

                    Swal.update({ html: html });

                    // Now, test the active connection
                    return fetch('{{ route("master.configurations.test-whatsapp-connection") }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });
                })
                .then(response => response.json())
                .then(result => {
                    let connStatus = result.success ? `<span class="badge bg-success">Sukses</span>` : `<span class="badge bg-danger">Gagal</span>`;
                    let connMessage = result.message;
                    let currentHtml = Swal.getHtml();
                    Swal.update({
                        icon: result.success ? 'success' : 'error',
                        title: 'Hasil Tes Koneksi',
                        html: currentHtml.replace('<p><strong>Test Koneksi Provider Aktif...</strong></p>',
                            `<div>
                                <p><strong>Hasil Tes Koneksi (${result.provider}):</strong> ${connStatus}</p>
                                <small>${connMessage}</small>
                            </div>`
                        ),
                        showConfirmButton: true,
                        showLoaderOnConfirm: false
                    });
                })
                .catch(error => {
                    Swal.fire('Error', error.message, 'error');
                });
        }
    });
}

// Toggle template section
function toggleTemplateSection() {
    alert('Fitur template section akan diimplementasikan');
}

// Test SMTP configuration
function testSmtpConfig() {
    alert('Fitur test SMTP akan diimplementasikan');
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            if (alert.classList.contains('show')) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        });
    }, 5000);
});
</script>
@endpush
