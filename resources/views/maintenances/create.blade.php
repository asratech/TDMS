@extends('layouts.sneat')

@section('title', 'Tambah Maintenance')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-3 mb-0">
            <span class="text-muted fw-light">Maintenance /</span> Tambah Maintenance
        </h4>
        <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-plus me-2"></i>
                        Form Tambah Maintenance
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('maintenances.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Cabang <span class="text-danger">*</span></label>
                                <select name="branch_id" id="branchSelect" class="form-select @error('branch_id') is-invalid @enderror" required>
                                    <option value="">Pilih Cabang</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }} ({{ $branch->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kendaraan <span class="text-danger">*</span></label>
                                <select name="vehicle_id" id="vehicleSelect" class="form-select @error('vehicle_id') is-invalid @enderror" required disabled>
                                    <option value="">Pilih cabang terlebih dahulu</option>
                                </select>
                                @error('vehicle_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="vehicleInfo" class="form-text text-muted" style="display: none;">
                                    <i class="bx bx-info-circle me-1"></i>
                                    <span id="vehicleInfoText">Memuat kendaraan...</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tipe Maintenance <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">Pilih Tipe</option>
                                    <option value="scheduled" {{ old('type') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                                    <option value="emergency" {{ old('type') === 'emergency' ? 'selected' : '' }}>Darurat</option>
                                    <option value="repair" {{ old('type') === 'repair' ? 'selected' : '' }}>Perbaikan</option>
                                    <option value="inspection" {{ old('type') === 'inspection' ? 'selected' : '' }}>Inspeksi</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label class="form-label">Judul Maintenance <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title') }}" placeholder="Contoh: Service Rutin 10.000 KM" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Prioritas <span class="text-danger">*</span></label>
                                <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                    <option value="">Pilih Prioritas</option>
                                    <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Rendah</option>
                                    <option value="medium" {{ old('priority') === 'medium' ? 'selected' : 'selected' }}>Sedang</option>
                                    <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>Tinggi</option>
                                    <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Mendesak</option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Maintenance <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="3" placeholder="Jelaskan detail maintenance yang akan dilakukan..." required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Masalah (Opsional)</label>
                            <textarea name="problem_description" class="form-control @error('problem_description') is-invalid @enderror" 
                                      rows="2" placeholder="Jelaskan masalah yang ditemukan (jika ada)...">{{ old('problem_description') }}</textarea>
                            @error('problem_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Dijadwalkan <span class="text-danger">*</span></label>
                                <input type="date" name="scheduled_date" class="form-control @error('scheduled_date') is-invalid @enderror" 
                                       value="{{ old('scheduled_date', now()->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" required>
                                @error('scheduled_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Estimasi Biaya (Rp)</label>
                                <input type="number" name="cost_estimate" class="form-control @error('cost_estimate') is-invalid @enderror" 
                                       value="{{ old('cost_estimate') }}" step="0.01" min="0" placeholder="0">
                                @error('cost_estimate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">KM Saat Ini</label>
                                <input type="number" name="current_km" class="form-control @error('current_km') is-invalid @enderror" 
                                       value="{{ old('current_km') }}" min="0" placeholder="0">
                                @error('current_km')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Vendor/Bengkel</label>
                                <input type="text" name="vendor_name" class="form-control @error('vendor_name') is-invalid @enderror" 
                                       value="{{ old('vendor_name') }}" placeholder="Nama bengkel atau vendor">
                                @error('vendor_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kontak Vendor</label>
                                <input type="text" name="vendor_contact" class="form-control @error('vendor_contact') is-invalid @enderror" 
                                       value="{{ old('vendor_contact') }}" placeholder="Nomor telepon atau email vendor">
                                @error('vendor_contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan Tambahan</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                      rows="2" placeholder="Catatan atau instruksi khusus...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-2"></i>Simpan Maintenance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="bx bx-info-circle me-2"></i>
                        Informasi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="bx bx-lightbulb me-2"></i>Tips
                        </h6>
                        <ul class="mb-0 small">
                            <li><strong>Pilih cabang terlebih dahulu</strong> untuk melihat kendaraan yang tersedia</li>
                            <li>Hanya kendaraan yang tersedia (available) yang dapat dijadwalkan maintenance</li>
                            <li>Kendaraan yang sedang dipinjam atau maintenance tidak dapat dipilih</li>
                            <li>Pilih tanggal yang realistis untuk maintenance</li>
                            <li>Sertakan estimasi biaya untuk perencanaan budget</li>
                            <li>Catat KM saat ini untuk tracking</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="bx bx-error-circle me-2"></i>Perhatian
                        </h6>
                        <p class="mb-0 small">
                            Setelah maintenance dijadwalkan, status kendaraan akan otomatis berubah menjadi "Maintenance" 
                            dan tidak dapat dipinjam hingga maintenance selesai.
                        </p>
                    </div>

                    <div class="border rounded p-3 mb-3">
                        <h6 class="mb-2">Status Kendaraan:</h6>
                        <ul class="list-unstyled small">
                            <li><span class="badge bg-success me-2">Tersedia</span> Dapat dijadwalkan maintenance</li>
                            <li><span class="badge bg-warning me-2">Dipinjam</span> Tidak dapat dijadwalkan</li>
                            <li><span class="badge bg-danger me-2">Maintenance</span> Sedang dalam maintenance</li>
                            <li><span class="badge bg-secondary me-2">Tidak Aktif</span> Kendaraan non-aktif</li>
                        </ul>
                    </div>

                    <div class="border rounded p-3">
                        <h6 class="mb-2">Tipe Maintenance:</h6>
                        <ul class="list-unstyled small">
                            <li><span class="badge bg-primary me-2">Terjadwal</span> Service rutin berkala</li>
                            <li><span class="badge bg-danger me-2">Darurat</span> Perbaikan mendadak</li>
                            <li><span class="badge bg-warning me-2">Perbaikan</span> Perbaikan kerusakan</li>
                            <li><span class="badge bg-info me-2">Inspeksi</span> Pemeriksaan kondisi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSelect = document.getElementById('branchSelect');
    const vehicleSelect = document.getElementById('vehicleSelect');
    const vehicleInfo = document.getElementById('vehicleInfo');
    const vehicleInfoText = document.getElementById('vehicleInfoText');
    const submitBtn = document.querySelector('button[type="submit"]');

    // Auto-format currency input
    const costInput = document.querySelector('input[name="cost_estimate"]');
    if (costInput) {
        costInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9.]/g, '');
        });
    }

    // Auto-format KM input
    const kmInput = document.querySelector('input[name="current_km"]');
    if (kmInput) {
        kmInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    // Branch selection change handler
    if (branchSelect) {
        branchSelect.addEventListener('change', function() {
            const branchId = this.value;

            if (!branchId) {
                // Reset vehicle select
                vehicleSelect.innerHTML = '<option value="">Pilih cabang terlebih dahulu</option>';
                vehicleSelect.disabled = true;
                vehicleInfo.style.display = 'none';
                updateSubmitButton(false);
                return;
            }

            // Show loading state
            vehicleSelect.innerHTML = '<option value="">Memuat kendaraan...</option>';
            vehicleSelect.disabled = true;
            vehicleInfo.style.display = 'block';
            vehicleInfoText.textContent = 'Memuat kendaraan...';
            vehicleInfo.className = 'form-text text-muted';

            // Fetch vehicles by branch
            fetch(`{{ route('maintenances.vehicles-by-branch') }}?branch_id=${branchId}`)
                .then(response => response.json())
                .then(data => {
                    populateVehicleSelect(data);
                })
                .catch(error => {
                    console.error('Error fetching vehicles:', error);
                    vehicleSelect.innerHTML = '<option value="">Error memuat kendaraan</option>';
                    vehicleInfo.style.display = 'block';
                    vehicleInfoText.textContent = 'Error memuat kendaraan. Silakan coba lagi.';
                    vehicleInfo.className = 'form-text text-danger';
                });
        });
    }

    function populateVehicleSelect(data) {
        vehicleSelect.innerHTML = '<option value="">Pilih Kendaraan</option>';

        let hasAvailable = false;

        // Add available vehicles
        if (data.available && data.available.length > 0) {
            const availableGroup = document.createElement('optgroup');
            availableGroup.label = 'Kendaraan Tersedia';

            data.available.forEach(vehicle => {
                const option = document.createElement('option');
                option.value = vehicle.id;
                option.textContent = `${vehicle.license_plate} - ${vehicle.vehicle_type}`;
                availableGroup.appendChild(option);
                hasAvailable = true;
            });

            vehicleSelect.appendChild(availableGroup);
        }

        // Add maintenance vehicles (disabled)
        if (data.maintenance && data.maintenance.length > 0) {
            const maintenanceGroup = document.createElement('optgroup');
            maintenanceGroup.label = 'Sedang Maintenance (Tidak Dapat Dipilih)';

            data.maintenance.forEach(vehicle => {
                const option = document.createElement('option');
                option.value = vehicle.id;
                option.textContent = `${vehicle.license_plate} - ${vehicle.vehicle_type}`;
                option.disabled = true;
                maintenanceGroup.appendChild(option);
            });

            vehicleSelect.appendChild(maintenanceGroup);
        }

        // Update UI based on availability
        vehicleSelect.disabled = false;

        if (hasAvailable) {
            vehicleInfo.style.display = 'block';
            vehicleInfoText.textContent = `${data.available.length} kendaraan tersedia untuk maintenance.`;
            vehicleInfo.className = 'form-text text-success';
            updateSubmitButton(true);
        } else {
            vehicleInfo.style.display = 'block';
            vehicleInfoText.textContent = 'Tidak ada kendaraan yang tersedia untuk maintenance di cabang ini.';
            vehicleInfo.className = 'form-text text-warning';
            updateSubmitButton(false);
        }
    }

    function updateSubmitButton(hasVehicles) {
        if (!submitBtn) return;

        if (hasVehicles) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bx bx-save me-2"></i>Simpan Maintenance';
            submitBtn.classList.remove('btn-secondary');
            submitBtn.classList.add('btn-primary');
        } else {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bx bx-x me-2"></i>Tidak Ada Kendaraan Tersedia';
            submitBtn.classList.remove('btn-primary');
            submitBtn.classList.add('btn-secondary');
        }
    }

    // Vehicle selection change handler
    if (vehicleSelect) {
        vehicleSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];

            if (selectedOption.disabled) {
                this.value = '';
                alert('Kendaraan ini sedang tidak tersedia untuk maintenance.');
            }
        });
    }

    // Initialize submit button state
    updateSubmitButton(false);
});
</script>
@endsection
