@extends('layouts.sneat')

@section('title', 'Edit Kendaraan - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Kendaraan</h1>
    <div>
        <a href="{{ route('master.vehicles.show', $vehicle) }}" class="btn btn-info">
            <i class="fas fa-eye me-2"></i>
            Lihat Detail
        </a>
        <a href="{{ route('master.vehicles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('master.vehicles.update', $vehicle) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="vehicle_type" class="form-label">Tipe Kendaraan <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('vehicle_type') is-invalid @enderror" 
                               id="vehicle_type" 
                               name="vehicle_type" 
                               value="{{ old('vehicle_type', $vehicle->vehicle_type) }}" 
                               required
                               placeholder="Contoh: Toyota Avanza">
                        @error('vehicle_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="license_plate" class="form-label">
                            Nomor Polisi <span class="text-danger">*</span>
                            <small class="text-muted">(tanpa spasi, akan dicek ketersediaan)</small>
                        </label>
                        <input type="text"
                               class="form-control @error('license_plate') is-invalid @enderror"
                               id="license_plate"
                               name="license_plate"
                               value="{{ old('license_plate', $vehicle->license_plate) }}"
                               required
                               placeholder="Contoh: B1234ABC"
                               style="text-transform: uppercase;"
                               maxlength="15"
                               data-vehicle-id="{{ $vehicle->id }}">
                        @error('license_plate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="chassis_number" class="form-label">Nomor Rangka <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('chassis_number') is-invalid @enderror" 
                               id="chassis_number" 
                               name="chassis_number" 
                               value="{{ old('chassis_number', $vehicle->chassis_number) }}" 
                               required
                               placeholder="Nomor rangka kendaraan">
                        @error('chassis_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="engine_number" class="form-label">Nomor Mesin <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('engine_number') is-invalid @enderror" 
                               id="engine_number" 
                               name="engine_number" 
                               value="{{ old('engine_number', $vehicle->engine_number) }}" 
                               required
                               placeholder="Nomor mesin kendaraan">
                        @error('engine_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="color" class="form-label">Warna <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('color') is-invalid @enderror" 
                               id="color" 
                               name="color" 
                               value="{{ old('color', $vehicle->color) }}" 
                               required
                               placeholder="Contoh: Putih">
                        @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="branch_id" class="form-label">Cabang <span class="text-danger">*</span></label>
                        <select class="form-select @error('branch_id') is-invalid @enderror" 
                                id="branch_id" 
                                name="branch_id" 
                                required>
                            <option value="">Pilih Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" 
                                        {{ old('branch_id', $vehicle->branch_id) == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }} ({{ $branch->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" 
                                name="status" 
                                required>
                            <option value="available" {{ old('status', $vehicle->status) == 'available' ? 'selected' : '' }}>
                                Tersedia
                            </option>
                            <option value="borrowed" {{ old('status', $vehicle->status) == 'borrowed' ? 'selected' : '' }}>
                                Dipinjam
                            </option>
                            <option value="maintenance" {{ old('status', $vehicle->status) == 'maintenance' ? 'selected' : '' }}>
                                Maintenance
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3"
                                  placeholder="Deskripsi tambahan kendaraan (opsional)">{{ old('description', $vehicle->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Status Aktif</label>
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', $vehicle->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Kendaraan Aktif
                            </label>
                        </div>
                        <small class="text-muted">Uncheck untuk menonaktifkan kendaraan</small>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('master.vehicles.show', $vehicle) }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const licensePlateInput = document.getElementById('license_plate');
    const submitButton = document.querySelector('button[type="submit"]');
    const vehicleId = licensePlateInput.getAttribute('data-vehicle-id');

    let licensePlateValid = true; // Start as valid for edit form
    let originalValue = licensePlateInput.value;

    // Debounce function to limit API calls
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Validate license plate function
    async function validateLicensePlate(value) {
        if (!value.trim()) {
            clearValidation(licensePlateInput);
            licensePlateValid = false;
            updateSubmitButton();
            return;
        }

        // If value hasn't changed from original, mark as valid
        if (value === originalValue) {
            clearValidation(licensePlateInput);
            licensePlateValid = true;
            updateSubmitButton();
            return;
        }

        // Show loading state
        showLoadingState(licensePlateInput);

        try {
            const response = await fetch('{{ route("master.vehicles.validate-license-plate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    license_plate: value,
                    vehicle_id: vehicleId
                })
            });

            const data = await response.json();

            if (data.valid) {
                showValidState(licensePlateInput, data.message);
                licensePlateValid = true;

                // Update input value with cleaned value
                if (data.cleaned_value && data.cleaned_value !== value) {
                    licensePlateInput.value = data.cleaned_value;
                }
            } else {
                showInvalidState(licensePlateInput, data.message);
                licensePlateValid = false;
            }
        } catch (error) {
            console.error('Validation error:', error);
            clearValidation(licensePlateInput);
            licensePlateValid = false;
        }

        updateSubmitButton();
    }

    // Show loading state
    function showLoadingState(inputElement) {
        inputElement.classList.remove('is-valid', 'is-invalid');

        // Remove existing feedback
        const existingFeedback = inputElement.parentNode.querySelector('.validation-feedback');
        if (existingFeedback) {
            existingFeedback.remove();
        }

        // Add loading feedback
        const loadingFeedback = document.createElement('div');
        loadingFeedback.className = 'validation-feedback text-info';
        loadingFeedback.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Memeriksa nomor polisi...';
        inputElement.parentNode.appendChild(loadingFeedback);
    }

    // Show valid state
    function showValidState(inputElement, message) {
        inputElement.classList.remove('is-invalid');
        inputElement.classList.add('is-valid');

        // Remove existing feedback
        const existingFeedback = inputElement.parentNode.querySelector('.validation-feedback');
        if (existingFeedback) {
            existingFeedback.remove();
        }

        // Add valid feedback
        const validFeedback = document.createElement('div');
        validFeedback.className = 'validation-feedback valid-feedback';
        validFeedback.innerHTML = '<i class="bx bx-check me-1"></i>' + message;
        inputElement.parentNode.appendChild(validFeedback);
    }

    // Show invalid state
    function showInvalidState(inputElement, message) {
        inputElement.classList.remove('is-valid');
        inputElement.classList.add('is-invalid');

        // Remove existing feedback
        const existingFeedback = inputElement.parentNode.querySelector('.validation-feedback');
        if (existingFeedback) {
            existingFeedback.remove();
        }

        // Add invalid feedback
        const invalidFeedback = document.createElement('div');
        invalidFeedback.className = 'validation-feedback invalid-feedback';
        invalidFeedback.innerHTML = '<i class="bx bx-x me-1"></i>' + message;
        inputElement.parentNode.appendChild(invalidFeedback);
    }

    // Clear validation state
    function clearValidation(inputElement) {
        inputElement.classList.remove('is-valid', 'is-invalid');

        const existingFeedback = inputElement.parentNode.querySelector('.validation-feedback');
        if (existingFeedback) {
            existingFeedback.remove();
        }
    }

    // Update submit button state
    function updateSubmitButton() {
        const licensePlateValue = licensePlateInput.value.trim();

        if (licensePlateValue && licensePlateValid) {
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fas fa-save me-2"></i>Update';
        } else if (licensePlateValue && !licensePlateValid) {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Periksa Nomor Polisi';
        } else {
            submitButton.disabled = false; // Allow submission for empty validation
            submitButton.innerHTML = '<i class="fas fa-save me-2"></i>Update';
        }
    }

    // Debounced validation function
    const debouncedLicensePlateValidation = debounce(validateLicensePlate, 500);

    // Auto uppercase and remove spaces, validate license plate
    licensePlateInput.addEventListener('input', function(e) {
        // Remove spaces and convert to uppercase
        let value = this.value.replace(/\s/g, '').toUpperCase();

        // Only allow letters and numbers
        value = value.replace(/[^A-Z0-9]/g, '');

        // Update input value
        this.value = value;

        // Validate if not empty
        if (value) {
            debouncedLicensePlateValidation(value);
        } else {
            clearValidation(this);
            licensePlateValid = false;
            updateSubmitButton();
        }
    });

    // Form submission validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const licensePlateValue = licensePlateInput.value.trim();

        if (licensePlateValue && !licensePlateValid) {
            e.preventDefault();

            // Show alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-dismissible';
            alertDiv.innerHTML = `
                <strong>Gagal Mengupdate!</strong> Pastikan nomor polisi valid dan belum terdaftar.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            // Insert alert before form
            this.parentNode.insertBefore(alertDiv, this);

            // Auto dismiss after 5 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
        }
    });
});
</script>

<style>
.validation-feedback {
    display: block !important;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
}

.validation-feedback.text-info {
    color: #0dcaf0 !important;
}

.valid-feedback {
    color: #198754 !important;
}

.invalid-feedback {
    color: #dc3545 !important;
}

button[type="submit"]:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
@endpush
@endsection
