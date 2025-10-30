@extends('layouts.sneat')

@section('title', 'Tambah Template Notifikasi - Peminjaman Test Drive')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Template Notifikasi
                </h5>
                <a href="{{ route('master.notification-templates.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali
                </a>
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
                <form action="{{ route('master.notification-templates.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Template <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="Nama template notifikasi" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Tipe Template <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Pilih Tipe Template</option>
                                    <option value="2fa" {{ old('type') == '2fa' ? 'selected' : '' }}>2FA Verification</option>
                                    <option value="loan_request" {{ old('type') == 'loan_request' ? 'selected' : '' }}>Loan Request</option>
                                    <option value="new_approval_request" {{ old('type') == 'new_approval_request' ? 'selected' : '' }}>New Approval Request</option>
                                    <option value="approval_approved" {{ old('type') == 'approval_approved' ? 'selected' : '' }}>Approval Approved</option>
                                    <option value="approval_rejected" {{ old('type') == 'approval_rejected' ? 'selected' : '' }}>Approval Rejected</option>
                                    <option value="return_reminder" {{ old('type') == 'return_reminder' ? 'selected' : '' }}>Return Reminder</option>
                                    <option value="vehicle_returned" {{ old('type') == 'vehicle_returned' ? 'selected' : '' }}>Vehicle Returned</option>
                                    <option value="custom" {{ old('type') == 'custom' ? 'selected' : '' }}>Custom Template</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Template <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" 
                                       placeholder="Judul yang akan ditampilkan" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="template" class="form-label">Isi Template <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('template') is-invalid @enderror" 
                                          id="template" name="template" rows="10" 
                                          placeholder="Isi template notifikasi WhatsApp..." required>{{ old('template') }}</textarea>
                                @error('template')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Gunakan format <code>@{{nama_variabel}}</code> untuk data dinamis. 
                                    Contoh: <code>@{{borrower_name}}</code>, <code>@{{transaction_number}}</code>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="variables" class="form-label">Variabel Template</label>
                                <input type="text" class="form-control @error('variables') is-invalid @enderror" 
                                       id="variables" name="variables_input" value="{{ old('variables_input') }}" 
                                       placeholder="code, transaction_number, borrower_name, vehicle_type">
                                @error('variables')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Pisahkan dengan koma untuk multiple variabel. Contoh: code, transaction_number, borrower_name
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Tips Formatting WhatsApp:</strong>
                                <ul class="mb-0 mt-2">
                                    <li><code>*text*</code> - Bold text</li>
                                    <li><code>_text_</code> - Italic text</li>
                                    <li><code>~text~</code> - Strikethrough text</li>
                                    <li><code>```text```</code> - Monospace text</li>
                                    <li>Gunakan line break untuk paragraf baru</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('master.notification-templates.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Template
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-update variables based on template type
    const typeSelect = document.getElementById('type');
    const variablesInput = document.getElementById('variables');
    
    const templateVariables = {
        '2fa': 'code',
        'loan_request': 'transaction_number, borrower_name, employee_id, branch_name, vehicle_type, license_plate, loan_date, return_date, purpose',
        'new_approval_request': 'transaction_number, borrower_name, vehicle_type, license_plate, loan_date, return_date',
        'approval_approved': 'transaction_number, borrower_name, vehicle_type, license_plate, loan_date, return_date',
        'approval_rejected': 'transaction_number, borrower_name, vehicle_type, license_plate, reason',
        'return_reminder': 'transaction_number, vehicle_type, license_plate, return_date',
        'vehicle_returned': 'transaction_number, borrower_name, vehicle_type, license_plate, return_date',
        'custom': ''
    };
    
    typeSelect.addEventListener('change', function() {
        if (templateVariables[this.value] !== undefined) {
            variablesInput.value = templateVariables[this.value];
        }
    });
    
    // Convert variables input to array before form submission
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const variablesValue = variablesInput.value;
        if (variablesValue) {
            // Create hidden input for variables array
            const variablesArray = variablesValue.split(',').map(v => v.trim()).filter(v => v);
            
            // Remove existing hidden inputs
            const existingInputs = form.querySelectorAll('input[name^="variables["]');
            existingInputs.forEach(input => input.remove());
            
            // Add new hidden inputs
            variablesArray.forEach((variable, index) => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `variables[${index}]`;
                hiddenInput.value = variable;
                form.appendChild(hiddenInput);
            });
        }
    });
});
</script>
@endpush
