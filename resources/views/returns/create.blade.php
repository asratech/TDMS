@extends('layouts.sneat')

@section('title', 'Proses Pengembalian - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">
        <i class="fas fa-undo me-2"></i>
        Proses Pengembalian Kendaraan
    </h1>
    <a href="{{ route('returns.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Loan Information -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Informasi Peminjaman
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>No. Transaksi:</strong></div>
                    <div class="col-sm-7">
                        <span class="badge bg-info">{{ $return->transaction_number }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Peminjam:</strong></div>
                    <div class="col-sm-7">{{ $return->borrower_name }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Cabang:</strong></div>
                    <div class="col-sm-7">
                        <span class="badge bg-secondary">{{ $return->branch?->name ?? 'Cabang Tidak Diset' }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Tanggal Pinjam:</strong></div>
                    <div class="col-sm-7">{{ $return->loan_date->format('d F Y') }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Status:</strong></div>
                    <div class="col-sm-7">
                        @switch($return->status)
                            @case('approved')
                                <span class="badge bg-primary">Disetujui</span>
                                @break
                            @case('borrowed')
                                <span class="badge bg-warning">Dipinjam</span>
                                @break
                            @default
                                <span class="badge bg-secondary">{{ ucfirst($return->status) }}</span>
                        @endswitch
                    </div>
                </div>
                <div class="row mb-0">
                    <div class="col-sm-5"><strong>Tanggal Kembali:</strong></div>
                    <div class="col-sm-7">
                        {{ $return->return_date->format('d F Y') }}
                        @if($return->return_date->isPast())
                            <span class="badge bg-danger ms-1">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Terlambat
                            </span>
                        @else
                            <span class="badge bg-success ms-1">
                                <i class="fas fa-check me-1"></i>
                                Tepat Waktu
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fas fa-car me-2"></i>
                    Informasi Kendaraan
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Tipe:</strong></div>
                    <div class="col-sm-7">{{ $return->vehicle?->vehicle_type ?? 'Kendaraan Tidak Diset' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Nomor Polisi:</strong></div>
                    <div class="col-sm-7">
                        <span class="badge bg-dark">{{ $return->vehicle?->license_plate ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Warna:</strong></div>
                    <div class="col-sm-7">{{ $return->vehicle?->color ?? 'N/A' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>No. Rangka:</strong></div>
                    <div class="col-sm-7">
                        <small class="text-muted">{{ $return->vehicle?->chassis_number ?? 'N/A' }}</small>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>No. Mesin:</strong></div>
                    <div class="col-sm-7">
                        <small class="text-muted">{{ $return->vehicle?->engine_number ?? 'N/A' }}</small>
                    </div>
                </div>
                <div class="row mb-0">
                    <div class="col-sm-5"><strong>KM Awal:</strong></div>
                    <div class="col-sm-7">
                        <span class="badge bg-warning text-dark">{{ number_format($return->initial_km ?? 0) }} KM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Return Form -->
<form action="{{ route('returns.store', $return) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <!-- Vehicle Condition -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">
                        <i class="fas fa-clipboard-check me-2"></i>
                        Kondisi Kendaraan & Pengembalian
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="final_km" class="form-label">Kilometer Akhir <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number"
                                   class="form-control @error('final_km') is-invalid @enderror"
                                   id="final_km"
                                   name="final_km"
                                   value="{{ old('final_km') }}"
                                   min="{{ $return->initial_km ?? 0 }}"
                                   required
                                   placeholder="Masukkan kilometer akhir">
                            <span class="input-group-text">KM</span>
                            @error('final_km')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            KM awal: {{ number_format($return->initial_km ?? 0) }} KM
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="fuel_level" class="form-label">Level Bahan Bakar <span class="text-danger">*</span></label>
                                        <select class="form-select @error('fuel_level') is-invalid @enderror" id="fuel_level" name="fuel_level" required>
                                            <option value="">Pilih Level Bahan Bakar</option>
                                            <option value="empty" {{ old('fuel_level') == 'empty' ? 'selected' : '' }}>Kosong</option>
                                            <option value="quarter" {{ old('fuel_level') == 'quarter' ? 'selected' : '' }}>1/4 Tank</option>
                                            <option value="half" {{ old('fuel_level') == 'half' ? 'selected' : '' }}>1/2 Tank</option>
                                            <option value="three_quarter" {{ old('fuel_level') == 'three_quarter' ? 'selected' : '' }}>3/4 Tank</option>
                                            <option value="full" {{ old('fuel_level') == 'full' ? 'selected' : '' }}>Penuh</option>
                                        </select>
                                        @error('fuel_level')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="vehicle_condition" class="form-label">Kondisi Umum Kendaraan <span class="text-danger">*</span></label>
                                        <select class="form-select @error('vehicle_condition') is-invalid @enderror" id="vehicle_condition" name="vehicle_condition" required>
                                            <option value="">Pilih Kondisi Kendaraan</option>
                                            <option value="excellent" {{ old('vehicle_condition') == 'excellent' ? 'selected' : '' }}>Sangat Baik</option>
                                            <option value="good" {{ old('vehicle_condition') == 'good' ? 'selected' : '' }}>Baik</option>
                                            <option value="fair" {{ old('vehicle_condition') == 'fair' ? 'selected' : '' }}>Cukup</option>
                                            <option value="poor" {{ old('vehicle_condition') == 'poor' ? 'selected' : '' }}>Buruk</option>
                                        </select>
                                        @error('vehicle_condition')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="damage_notes" class="form-label">Catatan Kerusakan/Masalah</label>
                                        <textarea class="form-control @error('damage_notes') is-invalid @enderror" 
                                                  id="damage_notes" name="damage_notes" rows="3" 
                                                  placeholder="Jelaskan jika ada kerusakan atau masalah pada kendaraan...">{{ old('damage_notes') }}</textarea>
                                        @error('damage_notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-0">
                                        <label for="return_notes" class="form-label">Catatan Pengembalian</label>
                                        <textarea class="form-control @error('return_notes') is-invalid @enderror" 
                                                  id="return_notes" name="return_notes" rows="3" 
                                                  placeholder="Catatan tambahan untuk pengembalian...">{{ old('return_notes') }}</textarea>
                                        @error('return_notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

        <!-- Photo Upload -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-camera me-2"></i>
                        Foto Kendaraan Setelah Pengembalian
                    </h6>
                </div>
                <div class="card-body">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-1"></i>
                                        <strong>Wajib:</strong> Upload foto dari 4 sisi kendaraan (depan, belakang, kiri, kanan).
                                        <strong>Opsional:</strong> Interior, dashboard, dan foto kerusakan jika ada.
                                    </div>

                                    <!-- Required Photos -->
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label for="photo_front" class="form-label">
                                                Foto Depan <span class="text-danger">*</span>
                                                <small class="text-info d-block"><i class="fas fa-camera me-1"></i>Gunakan kamera</small>
                                            </label>
                                            <input type="file" class="form-control camera-only @error('photos.front') is-invalid @enderror" 
                                                   id="photo_front" name="photos[front]" accept="image/*" capture="environment" required>
                                            @error('photos.front')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label for="photo_back" class="form-label">
                                                Foto Belakang <span class="text-danger">*</span>
                                                <small class="text-info d-block"><i class="fas fa-camera me-1"></i>Gunakan kamera</small>
                                            </label>
                                            <input type="file" class="form-control camera-only @error('photos.back') is-invalid @enderror" 
                                                   id="photo_back" name="photos[back]" accept="image/*" capture="environment" required>
                                            @error('photos.back')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label for="photo_left" class="form-label">
                                                Foto Kiri <span class="text-danger">*</span>
                                                <small class="text-info d-block"><i class="fas fa-camera me-1"></i>Gunakan kamera</small>
                                            </label>
                                            <input type="file" class="form-control camera-only @error('photos.left') is-invalid @enderror" 
                                                   id="photo_left" name="photos[left]" accept="image/*" capture="environment" required>
                                            @error('photos.left')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label for="photo_right" class="form-label">
                                                Foto Kanan <span class="text-danger">*</span>
                                                <small class="text-info d-block"><i class="fas fa-camera me-1"></i>Gunakan kamera</small>
                                            </label>
                                            <input type="file" class="form-control camera-only @error('photos.right') is-invalid @enderror" 
                                                   id="photo_right" name="photos[right]" accept="image/*" capture="environment" required>
                                            @error('photos.right')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Optional Photos -->
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label for="photo_interior" class="form-label">
                                                Foto Interior
                                                <small class="text-info d-block"><i class="fas fa-camera me-1"></i>Gunakan kamera</small>
                                            </label>
                                            <input type="file" class="form-control camera-only @error('photos.interior') is-invalid @enderror" 
                                                   id="photo_interior" name="photos[interior]" accept="image/*" capture="environment">
                                            @error('photos.interior')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label for="photo_dashboard" class="form-label">
                                                Foto Dashboard
                                                <small class="text-info d-block"><i class="fas fa-camera me-1"></i>Gunakan kamera</small>
                                            </label>
                                            <input type="file" class="form-control camera-only @error('photos.dashboard') is-invalid @enderror" 
                                                   id="photo_dashboard" name="photos[dashboard]" accept="image/*" capture="environment">
                                            @error('photos.dashboard')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="photo_damage" class="form-label">
                                                Foto Kerusakan (jika ada)
                                                <small class="text-info d-block"><i class="fas fa-camera me-1"></i>Gunakan kamera</small>
                                            </label>
                                            <input type="file" class="form-control camera-only @error('photos.damage') is-invalid @enderror" 
                                                   id="photo_damage" name="photos[damage]" accept="image/*" capture="environment">
                                            @error('photos.damage')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="alert alert-info mt-3">
                                        <i class="fas fa-camera me-2"></i>
                                        <strong>Informasi:</strong> 
                                        <span class="d-block mt-1">
                                            📱 <strong>Mobile:</strong> Kamera akan terbuka langsung untuk mengambil foto
                                        </span>
                                        <span class="d-block">
                                            💻 <strong>Desktop/Laptop:</strong> Webcam akan digunakan untuk mengambil foto
                                        </span>
                                        <small class="text-muted d-block mt-2">
                                            Foto harus diambil langsung menggunakan kamera/webcam, bukan dari galeri atau file.
                                        </small>
                                    </div>
                                    <small class="text-muted">
                                        Format: JPG, PNG. Maksimal 5MB per foto.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('returns.index') }}" class="btn btn-secondary">
            <i class="fas fa-times me-2"></i>
            Batal
        </a>
        <button type="submit" class="btn btn-success">
            <i class="fas fa-check me-2"></i>
            Proses Pengembalian
        </button>
    </div>
</form>

@push('scripts')
<script>
// Global variables for webcam functionality
let currentStream = null;
let currentInput = null;

// Function to open webcam capture modal
function openWebcamCapture(input) {
    currentInput = input;
    
    // Create modal HTML
    const modalHTML = `
        <div id="webcamModal" class="modal fade" tabindex="-1" style="z-index: 9999;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-camera me-2"></i>
                            Ambil Foto - ${input.previousElementSibling.textContent.trim()}
                        </h5>
                        <button type="button" class="btn-close" onclick="closeWebcamModal()"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div id="webcamContainer">
                            <video id="webcamVideo" width="640" height="480" autoplay style="border: 2px solid #ddd; border-radius: 8px;"></video>
                            <canvas id="webcamCanvas" width="640" height="480" style="display: none;"></canvas>
                        </div>
                        <div class="mt-3">
                            <button type="button" class="btn btn-primary btn-lg" onclick="capturePhoto()">
                                <i class="fas fa-camera me-2"></i>Ambil Foto
                            </button>
                            <button type="button" class="btn btn-secondary btn-lg ms-2" onclick="closeWebcamModal()">
                                <i class="fas fa-times me-2"></i>Batal
                            </button>
                        </div>
                        <div id="capturePreview" class="mt-3" style="display: none;">
                            <img id="capturedImage" style="max-width: 300px; border: 2px solid #28a745; border-radius: 8px;">
                            <div class="mt-2">
                                <button type="button" class="btn btn-success" onclick="usePhoto()">
                                    <i class="fas fa-check me-2"></i>Gunakan Foto
                                </button>
                                <button type="button" class="btn btn-warning" onclick="retakePhoto()">
                                    <i class="fas fa-redo me-2"></i>Ambil Ulang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('webcamModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('webcamModal'));
    modal.show();
    
    // Start webcam
    startWebcam();
}

// Function to start webcam
async function startWebcam() {
    try {
        const video = document.getElementById('webcamVideo');
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                width: { ideal: 1280 },
                height: { ideal: 720 },
                facingMode: 'environment' // Try to use back camera if available
            } 
        });
        
        currentStream = stream;
        video.srcObject = stream;
    } catch (error) {
        console.error('Error accessing webcam:', error);
        alert('Tidak dapat mengakses webcam. Pastikan webcam tersedia dan izin telah diberikan.');
        closeWebcamModal();
    }
}

// Function to capture photo
function capturePhoto() {
    const video = document.getElementById('webcamVideo');
    const canvas = document.getElementById('webcamCanvas');
    const context = canvas.getContext('2d');
    
    // Draw video frame to canvas
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    // Convert to blob and show preview
    canvas.toBlob(function(blob) {
        const url = URL.createObjectURL(blob);
        const capturedImage = document.getElementById('capturedImage');
        capturedImage.src = url;
        
        // Hide video, show preview
        document.getElementById('webcamContainer').style.display = 'none';
        document.getElementById('capturePreview').style.display = 'block';
        
        // Store blob for later use
        capturedImage.photoBlob = blob;
    }, 'image/jpeg', 0.8);
}

// Function to use captured photo
function usePhoto() {
    const capturedImage = document.getElementById('capturedImage');
    const blob = capturedImage.photoBlob;
    
    if (blob && currentInput) {
        // Create file from blob
        const file = new File([blob], `photo_${Date.now()}.jpg`, { type: 'image/jpeg' });
        
        // Create FileList-like object
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        currentInput.files = dataTransfer.files;
        
        // Trigger change event
        const event = new Event('change', { bubbles: true });
        currentInput.dispatchEvent(event);
        
        closeWebcamModal();
    }
}

// Function to retake photo
function retakePhoto() {
    document.getElementById('webcamContainer').style.display = 'block';
    document.getElementById('capturePreview').style.display = 'none';
}

// Function to close webcam modal
function closeWebcamModal() {
    // Stop webcam stream
    if (currentStream) {
        currentStream.getTracks().forEach(track => track.stop());
        currentStream = null;
    }
    
    // Remove modal
    const modal = document.getElementById('webcamModal');
    if (modal) {
        const bsModal = bootstrap.Modal.getInstance(modal);
        if (bsModal) {
            bsModal.hide();
        }
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
    
    currentInput = null;
}

document.addEventListener('DOMContentLoaded', function() {
    // Calculate distance traveled
    const finalKmInput = document.getElementById('final_km');
    const initialKm = {{ $return->initial_km ?? 0 }};

    if (finalKmInput) {
        finalKmInput.addEventListener('input', function() {
            const finalKm = parseInt(this.value) || 0;
            const distance = finalKm - initialKm;

            // Update distance display
            let distanceDisplay = document.getElementById('distance-display');
            if (!distanceDisplay) {
                distanceDisplay = document.createElement('small');
                distanceDisplay.id = 'distance-display';
                distanceDisplay.className = 'text-info d-block mt-1';
                this.parentNode.appendChild(distanceDisplay);
            }

            if (distance >= 0) {
                distanceDisplay.innerHTML = `<i class="fas fa-route me-1"></i>Jarak tempuh: ${distance.toLocaleString()} KM`;
                distanceDisplay.className = 'text-info d-block mt-1';
            } else {
                distanceDisplay.innerHTML = `<i class="fas fa-exclamation-triangle me-1"></i>KM akhir tidak boleh kurang dari KM awal`;
                distanceDisplay.className = 'text-danger d-block mt-1';
            }
        });
    }

    // Camera-only enforcement for photo inputs
    const cameraInputs = document.querySelectorAll('.camera-only');
    cameraInputs.forEach(input => {
        // Prevent file browsing by intercepting click events
        input.addEventListener('click', function(e) {
            // Check if device has camera capability
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Kamera tidak tersedia pada perangkat ini. Silakan gunakan perangkat dengan kamera.');
                e.preventDefault();
                return false;
            }
            
            // For desktop/laptop, use webcam capture instead of file input
            if (!/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                e.preventDefault();
                openWebcamCapture(input);
                return false;
            }
        });

        // Validate file source (additional security)
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Check file size (5MB limit)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 5MB.');
                    this.value = '';
                    return;
                }

                // Check if file appears to be from camera (recent timestamp)
                const now = new Date().getTime();
                const fileTime = file.lastModified;
                const timeDiff = now - fileTime;
                
                // If file is older than 1 hour, show warning (might be from gallery)
                if (timeDiff > 3600000) {
                    const confirmOldFile = confirm('File ini mungkin bukan dari kamera langsung. Pastikan Anda menggunakan kamera untuk mengambil foto baru. Lanjutkan?');
                    if (!confirmOldFile) {
                        this.value = '';
                        return;
                    }
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    let preview = input.parentNode.querySelector('.photo-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.className = 'photo-preview mt-2';
                        input.parentNode.appendChild(preview);
                    }

                    preview.innerHTML = `
                        <img src="${e.target.result}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                        <small class="text-success d-block"><i class="fas fa-check me-1"></i>Foto dari kamera siap diupload</small>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const finalKm = parseInt(document.getElementById('final_km').value) || 0;

        if (finalKm < initialKm) {
            e.preventDefault();
            alert('Kilometer akhir tidak boleh kurang dari kilometer awal!');
            return false;
        }

        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
        submitBtn.disabled = true;

        // Re-enable button after 10 seconds (in case of error)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 10000);
    });
});
</script>
@endpush
@endsection
