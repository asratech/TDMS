@extends('layouts.auth')

@section('title', 'Registrasi Akun')

@section('content')
<div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
        <!-- Register Card -->
        <div class="card">
            <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                    <a href="{{ route('login') }}" class="app-brand-link gap-2">
                        <span class="app-brand-logo demo">
                            <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <path d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z" id="path-1"></path>
                                    <path d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z" id="path-3"></path>
                                    <path d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z" id="path-4"></path>
                                    <path d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z" id="path-5"></path>
                                </defs>
                                <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                                        <g id="Icon" transform="translate(27.000000, 15.000000)">
                                            <g id="Mask" transform="translate(0.000000, 8.000000)">
                                                <mask id="mask-2" fill="white">
                                                    <use xlink:href="#path-1"></use>
                                                </mask>
                                                <use fill="#696cff" xlink:href="#path-1"></use>
                                                <g id="Path-3" mask="url(#mask-2)">
                                                    <use fill="#696cff" xlink:href="#path-3"></use>
                                                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3"></use>
                                                </g>
                                                <g id="Path-4" mask="url(#mask-2)">
                                                    <use fill="#696cff" xlink:href="#path-4"></use>
                                                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4"></use>
                                                </g>
                                            </g>
                                            <g id="Triangle" transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) ">
                                                <use fill="#696cff" xlink:href="#path-5"></use>
                                                <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </span>
                        <span class="app-brand-text demo text-body fw-bolder">Sneat</span>
                    </a>
                </div>
                <!-- /Logo -->
                <h4 class="mb-2">Registrasi Akun Baru</h4>
                <p class="mb-4">Daftar untuk menggunakan sistem peminjaman kendaraan</p>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="formAuthentication" class="mb-3" action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" placeholder="Masukkan nama lengkap" 
                                   value="{{ old('name') }}" autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="employee_id" class="form-label">
                                NIK Karyawan
                                <span class="text-danger">*</span>
                                <small class="text-muted">(akan dicek ketersediaan)</small>
                            </label>
                            <input type="text" class="form-control @error('employee_id') is-invalid @enderror"
                                   id="employee_id" name="employee_id" placeholder="Masukkan NIK karyawan"
                                   value="{{ old('employee_id') }}" required>
                            @error('employee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">
                                Username
                                <span class="text-danger">*</span>
                                <small class="text-muted">(unik, tanpa spasi)</small>
                            </label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                   id="username" name="username" placeholder="Masukkan username"
                                   value="{{ old('username') }}" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                Email
                                <span class="text-danger">*</span>
                                <small class="text-muted">(akan dicek ketersediaan)</small>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" placeholder="Masukkan email"
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" placeholder="Masukkan nomor telepon" 
                                   value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="branch_id" class="form-label">Cabang</label>
                        <select class="form-select @error('branch_id') is-invalid @enderror" 
                                id="branch_id" name="branch_id">
                            <option value="">Pilih Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                                       name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" 
                                       aria-describedby="password">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password_confirmation" class="form-control" 
                                       name="password_confirmation" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" 
                                       aria-describedby="password_confirmation">
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" required>
                            <label class="form-check-label" for="terms-conditions">
                                Saya setuju dengan
                                <a href="javascript:void(0);">Syarat dan Ketentuan</a>
                            </label>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary d-grid w-100">Daftar</button>
                </form>

                <p class="text-center">
                    <span>Sudah punya akun?</span>
                    <a href="{{ route('login') }}">
                        <span>Masuk di sini</span>
                    </a>
                </p>

                <div class="divider my-4">
                    <div class="divider-text">Informasi</div>
                </div>

                <div class="alert alert-info">
                    <h6 class="alert-heading">Proses Persetujuan</h6>
                    <p class="mb-2">
                        Setelah mendaftar, akun Anda akan menunggu persetujuan dari administrator.
                        Anda akan dihubungi setelah akun disetujui dan dapat mulai menggunakan sistem.
                    </p>
                    <hr class="my-2">
                    <small class="mb-0">
                        <strong>Catatan:</strong> Email dan NIK Karyawan akan divalidasi secara otomatis.
                        Pastikan data yang dimasukkan belum terdaftar di sistem.
                    </small>
                </div>
            </div>
        </div>
        <!-- Register Card -->
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const passwordToggles = document.querySelectorAll('.input-group-text');
    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                input.type = 'password';
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        });
    });

    // Real-time validation for email and employee_id
    const emailInput = document.getElementById('email');
    const employeeIdInput = document.getElementById('employee_id');
    const submitButton = document.querySelector('button[type="submit"]');

    let emailValid = false;
    let employeeIdValid = false;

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

    // Validate field function
    async function validateField(field, value, inputElement) {
        if (!value.trim()) {
            clearValidation(inputElement);
            return false;
        }

        // Show loading state
        showLoadingState(inputElement);

        try {
            const response = await fetch('{{ route("register.validate-field") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    field: field,
                    value: value
                })
            });

            const data = await response.json();

            if (data.valid) {
                showValidState(inputElement);
                return true;
            } else {
                showInvalidState(inputElement, data.message);
                return false;
            }
        } catch (error) {
            console.error('Validation error:', error);
            clearValidation(inputElement);
            return false;
        }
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
        loadingFeedback.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Memeriksa...';
        inputElement.parentNode.appendChild(loadingFeedback);
    }

    // Show valid state
    function showValidState(inputElement) {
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
        validFeedback.innerHTML = '<i class="bx bx-check me-1"></i>Tersedia';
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
        const emailValue = emailInput.value.trim();
        const employeeIdValue = employeeIdInput.value.trim();

        if (emailValue && employeeIdValue && emailValid && employeeIdValid) {
            submitButton.disabled = false;
            submitButton.innerHTML = 'Daftar';
        } else {
            submitButton.disabled = true;
            submitButton.innerHTML = 'Lengkapi Data';
        }
    }

    // Debounced validation functions
    const debouncedEmailValidation = debounce(async (value) => {
        emailValid = await validateField('email', value, emailInput);
        updateSubmitButton();
    }, 500);

    const debouncedEmployeeIdValidation = debounce(async (value) => {
        employeeIdValid = await validateField('employee_id', value, employeeIdInput);
        updateSubmitButton();
    }, 500);

    // Event listeners
    emailInput.addEventListener('input', function() {
        const value = this.value.trim();
        if (value) {
            debouncedEmailValidation(value);
        } else {
            clearValidation(this);
            emailValid = false;
            updateSubmitButton();
        }
    });

    employeeIdInput.addEventListener('input', function() {
        const value = this.value.trim();
        if (value) {
            debouncedEmployeeIdValidation(value);
        } else {
            clearValidation(this);
            employeeIdValid = false;
            updateSubmitButton();
        }
    });

    // Initial button state
    updateSubmitButton();

    // Form submission validation
    document.getElementById('formAuthentication').addEventListener('submit', function(e) {
        if (!emailValid || !employeeIdValid) {
            e.preventDefault();

            // Show alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-dismissible';
            alertDiv.innerHTML = `
                <strong>Registrasi Gagal!</strong> Pastikan email dan ID karyawan valid dan belum terdaftar.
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
