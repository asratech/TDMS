@extends('layouts.sneat')

@section('title', 'Buat Peminjaman - Peminjaman Test Drive')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Buat Peminjaman Baru</h1>
    <a href="{{ route('loans.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
</div>

{{-- Display validation errors --}}
@if($errors->has('user_validation'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bx bx-error-circle me-2"></i>
    {{ $errors->first('user_validation') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- Display overdue vehicles warning --}}
@if(isset($overdueVehicles) && $overdueVehicles->isNotEmpty())
<div class="card border-warning mb-4">
    <div class="card-header bg-warning text-dark">
        <h6 class="mb-0">
            <i class="bx bx-error-circle me-2"></i>
            Peringatan: Terdapat {{ $overdueVehicles->count() }} Kendaraan Terlambat di Cabang Ini
        </h6>
    </div>
    <div class="card-body">
        <div class="alert alert-warning mb-3">
            <i class="bx bx-info-circle me-2"></i>
            <strong>Informasi:</strong> Berikut adalah daftar kendaraan yang terlambat dikembalikan di cabang Anda.
            Harap koordinasi dengan peminjam untuk segera mengembalikan kendaraan.
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Peminjam</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Kembali</th>
                        <th>Keterlambatan</th>
                        <th>Kontak</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($overdueVehicles as $overdue)
                        @php
                            $daysOverdue = $overdue->return_date->diffInDays(now());
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('loans.show', $overdue) }}" class="text-primary fw-semibold">
                                    {{ $overdue->transaction_number }}
                                </a>
                            </td>
                            <td>
                                <div>
                                    <span class="fw-semibold">{{ $overdue->borrower_name }}</span>
                                    <small class="text-muted d-block">{{ $overdue->employee_id }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span>{{ $overdue->vehicle->vehicle_type }}</span>
                                    <small class="text-muted d-block">{{ $overdue->vehicle->license_plate }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="text-danger fw-bold">{{ $overdue->return_date->format('d/m/Y') }}</span>
                            </td>
                            <td>
                                <span class="badge bg-danger">{{ $daysOverdue }} hari</span>
                            </td>
                            <td>
                                <a href="tel:{{ $overdue->phone }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bx bx-phone me-1"></i>
                                    {{ $overdue->phone }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@if($vehicles->count() == 0)
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle me-2"></i>
    Tidak ada kendaraan yang tersedia di cabang Anda saat ini.
</div>
@else

<form action="{{ route('loans.store') }}" method="POST" id="loanForm">
    @csrf

    <!-- Informasi Peminjam -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Peminjam</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="borrower_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('borrower_name') is-invalid @enderror"
                               id="borrower_name"
                               name="borrower_name"
                               value="{{ old('borrower_name') }}"
                               required
                               placeholder="Nama lengkap peminjam">
                        @error('borrower_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="employee_id" class="form-label">NIK Karyawan <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('employee_id') is-invalid @enderror"
                               id="employee_id"
                               name="employee_id"
                               value="{{ old('employee_id') }}"
                               required
                               placeholder="NIK/ID Karyawan">
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor HP PIC <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('phone') is-invalid @enderror"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               required
                               placeholder="08xxxxxxxxxx">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="branch_id" class="form-label">Cabang <span class="text-danger">*</span></label>
                        <select class="form-select @error('branch_id') is-invalid @enderror"
                                id="branch_id"
                                name="branch_id"
                                required>
                            <option value="">Pilih Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ (old('branch_id', auth()->user()->branch_id) == $branch->id) ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="vehicle_id" class="form-label">Kendaraan <span class="text-danger">*</span></label>
                        <select class="form-select @error('vehicle_id') is-invalid @enderror"
                                id="vehicle_id"
                                name="vehicle_id"
                                required>
                            <option value="">Pilih Kendaraan</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->vehicle_type }} - {{ $vehicle->license_plate }} ({{ $vehicle->color }})
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Peminjaman -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Detail Peminjaman</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="category" class="form-label">Kategori Peminjaman <span class="text-danger">*</span></label>
                <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                    <option value="">Pilih Kategori</option>
                    <option value="test_drive" {{ old('category') === 'test_drive' ? 'selected' : '' }}>Test Drive</option>
                    <option value="operasional" {{ old('category') === 'operasional' ? 'selected' : '' }}>Operasional</option>
                </select>
                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="purpose" class="form-label">Tujuan Peminjaman <span class="text-danger">*</span></label>
                <textarea class="form-control @error('purpose') is-invalid @enderror"
                          id="purpose"
                          name="purpose"
                          rows="3"
                          required
                          placeholder="Jelaskan tujuan peminjaman kendaraan">{{ old('purpose') }}</textarea>
                @error('purpose')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Tanggal & Jam Peminjaman <span class="text-danger">*</span></label>
                        <div id="loanDateTimePicker"></div>
                        <!-- Hidden inputs for form submission -->
                        <input type="hidden"
                               id="loan_date_date"
                               name="loan_date_date"
                               value="{{ old('loan_date_date') }}">
                        <input type="hidden"
                               id="loan_date_time"
                               name="loan_date_time"
                               value="{{ old('loan_date_time') }}">
                        @error('loan_date_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @error('loan_date_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Tanggal & Jam Pengembalian <span class="text-danger">*</span></label>
                        <div id="returnDateTimePicker"></div>
                        <!-- Hidden inputs for form submission -->
                        <input type="hidden"
                               id="return_date_date"
                               name="return_date_date"
                               value="{{ old('return_date_date') }}">
                        <input type="hidden"
                               id="return_date_time"
                               name="return_date_time"
                               value="{{ old('return_date_time') }}">
                        @error('return_date_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @error('return_date_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="initial_km" class="form-label">KM Awal <span class="text-danger">*</span></label>
                        <input type="number"
                               class="form-control @error('initial_km') is-invalid @enderror"
                               id="initial_km"
                               name="initial_km"
                               value="{{ old('initial_km') }}"
                               min="0"
                               required
                               placeholder="KM pada speedometer">
                        @error('initial_km')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Submit Button -->
    <div class="card shadow">
        <div class="card-body">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save me-2"></i>
                    Buat Peminjaman
                </button>
            </div>
        </div>
    </div>
</form>

@endif

@push('styles')
<style>
/* Styling tambahan bisa ditambahkan bila diperlukan */
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/antd@5/dist/antd.min.css">
@endpush

@push('scripts')
<!-- React, ReactDOM, dayjs, Ant Design (UMD) -->
<script src="https://cdn.jsdelivr.net/npm/react@18/umd/react.production.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/customParseFormat.js"></script>
<script>dayjs.extend(dayjs_plugin_customParseFormat);</script>
<script src="https://cdn.jsdelivr.net/npm/antd@5/dist/antd.min.js"></script>
<script>
;(function(){
  if (window.__loansCreateInit) return;
  window.__loansCreateInit = true;

  // Cache old selected vehicle from previous submit (if any)
  var oldVehicleId = "{{ old('vehicle_id') }}";

  // Handle branch change to load vehicles
  var branchEl = document.getElementById('branch_id');
  if (branchEl) branchEl.addEventListener('change', function() {
    const branchId = this.value;
    const vehicleSelect = document.getElementById('vehicle_id');

    // Clear vehicle options
    vehicleSelect.innerHTML = '<option value="">Pilih Kendaraan</option>';

    if (branchId) {
        // Show loading state
        vehicleSelect.innerHTML = '<option value="">Memuat kendaraan...</option>';
        vehicleSelect.disabled = true;

        // Fetch vehicles for selected branch
        fetch(`{{ route('loans.vehicles.by-branch') }}?branch_id=${branchId}`)
            .then(response => response.json())
            .then(data => {
                vehicleSelect.innerHTML = '<option value="">Pilih Kendaraan</option>';

                if (data.vehicles && data.vehicles.length > 0) {
                    data.vehicles.forEach(vehicle => {
                        const option = document.createElement('option');
                        option.value = vehicle.id;
                        option.textContent = `${vehicle.vehicle_type} - ${vehicle.license_plate} (${vehicle.color})`;
                        vehicleSelect.appendChild(option);
                    });

                    // Restore previous selection if exists
                    if (oldVehicleId) {
                        const found = data.vehicles.some(v => String(v.id) === String(oldVehicleId));
                        if (found) {
                            vehicleSelect.value = oldVehicleId;
                            // Trigger change to autofill initial_km
                            vehicleSelect.dispatchEvent(new Event('change'));
                        }
                    }
                } else {
                    vehicleSelect.innerHTML = '<option value="">Tidak ada kendaraan tersedia</option>';
                }

                vehicleSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error fetching vehicles:', error);
                vehicleSelect.innerHTML = '<option value="">Error memuat kendaraan</option>';
                vehicleSelect.disabled = false;
            });
    }
  });

  // Removed: old min-date logic (we now use split date/time pickers and validate on backend)

// Autofill KM awal dari KM terakhir kendaraan setelah pengembalian
  var vehicleEl = document.getElementById('vehicle_id');
  if (vehicleEl) vehicleEl.addEventListener('change', function() {
    const vehicleId = this.value;
    const initialKmInput = document.getElementById('initial_km');
    if (!vehicleId) {
        initialKmInput.value = '';
        return;
    }

    const url = `{{ route('loans.vehicle-last-km', [], false) }}` + `?vehicle_id=${encodeURIComponent(vehicleId)}`;

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => res.json())
        .then(data => {
            if (data && typeof data.last_km !== 'undefined') {
                initialKmInput.value = data.last_km ?? 0;
            }
        })
        .catch(err => console.error('Error fetching last KM:', err));
  });

// Form submission with loading state
  var loanFormEl = document.getElementById('loanForm');
  if (loanFormEl) loanFormEl.addEventListener('submit', function() {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
  });

// Load vehicles for default branch on page load
  document.addEventListener('DOMContentLoaded', function() {
      var branchSelect = document.getElementById('branch_id');
      if (branchSelect && branchSelect.value) {
          // Trigger change event to load vehicles for default branch
          branchSelect.dispatchEvent(new Event('change'));
      }

      // If vehicles are already in DOM and a vehicle is selected on initial render, trigger change
      var vehicleSelect = document.getElementById('vehicle_id');
      if (vehicleSelect && vehicleSelect.value) {
          vehicleSelect.dispatchEvent(new Event('change'));
      }
  });
// Initialize split date & time pickers (24h)
  document.addEventListener('DOMContentLoaded', function() {
      var loanDateHidden = document.getElementById('loan_date_date');
      var loanTimeHidden = document.getElementById('loan_date_time');
      var returnDateHidden = document.getElementById('return_date_date');
      var returnTimeHidden = document.getElementById('return_date_time');

      var loanContainer = document.getElementById('loanDateTimePicker');
      var returnContainer = document.getElementById('returnDateTimePicker');

      var DatePicker = antd.DatePicker;
      var TimePicker = antd.TimePicker;
      var Space = antd.Space;

      function toDayjsDate(val) {
        if (!val) return null;
        var d = dayjs(val, 'DD/MM/YYYY', true);
        return d.isValid() ? d : null;
      }
      function toDayjsTime(val) {
        if (!val) return null;
        var t = dayjs(val, 'HH:mm', true);
        return t.isValid() ? t : null;
      }

      // Helper: disabled dates before today
      function disableBeforeToday(current) {
        return current && current < dayjs().startOf('day');
      }

      // Render Loan pickers
      if (loanContainer) {
        var LoanPickers = function() {
          var loanDate = React.useState(toDayjsDate(loanDateHidden && loanDateHidden.value))[0];
          var setLoanDate = React.useState()[1];
          var loanTime = React.useState(toDayjsTime(loanTimeHidden && loanTimeHidden.value))[0];
          var setLoanTime = React.useState()[1];

          return React.createElement(Space, { direction: 'horizontal' },
            React.createElement(DatePicker, {
              format: 'DD/MM/YYYY',
              value: loanDate,
              disabledDate: disableBeforeToday,
              onChange: function(val){
                if (loanDateHidden) loanDateHidden.value = val ? val.format('DD/MM/YYYY') : '';
                setLoanDate && setLoanDate(val);
              },
              placeholder: 'dd/mm/yyyy'
            }),
            React.createElement(TimePicker, {
              format: 'HH:mm',
              value: loanTime,
              onChange: function(val){
                if (loanTimeHidden) loanTimeHidden.value = val ? val.format('HH:mm') : '';
                setLoanTime && setLoanTime(val);
              },
              placeholder: 'HH:mm'
            })
          );
        };
        var loanRoot = ReactDOM.createRoot(loanContainer);
        loanRoot.render(React.createElement(LoanPickers));
      }

      // Render Return pickers, with min date following loan date if set
      if (returnContainer) {
        var ReturnPickers = function(){
          var [loanDateVal, setLoanDateVal] = React.useState(toDayjsDate(loanDateHidden && loanDateHidden.value));
          var [returnDateVal, setReturnDateVal] = React.useState(toDayjsDate(returnDateHidden && returnDateHidden.value));
          var [returnTimeVal, setReturnTimeVal] = React.useState(toDayjsTime(returnTimeHidden && returnTimeHidden.value));

          React.useEffect(function(){
            // sync loan date changes to disable dates for return
            var observer = function(){ setLoanDateVal(toDayjsDate(loanDateHidden && loanDateHidden.value)); };
            document.addEventListener('loanDateChanged', observer);
            return function(){ document.removeEventListener('loanDateChanged', observer); };
          }, []);

          function disabledReturnDate(current){
            var minDate = loanDateHidden && loanDateHidden.value ? toDayjsDate(loanDateHidden.value) : dayjs().startOf('day');
            return current && current < minDate.startOf('day');
          }

          function handleReturnDate(val){
            setReturnDateVal(val);
            if (returnDateHidden) returnDateHidden.value = val ? val.format('DD/MM/YYYY') : '';
            // if same day, ensure time not before loan time (handled loosely here)
            if (val && loanDateHidden && loanDateHidden.value && val.format('DD/MM/YYYY') === loanDateHidden.value && returnTimeHidden && loanTimeHidden && returnTimeHidden.value && loanTimeHidden.value) {
              var rt = dayjs(returnTimeHidden.value, 'HH:mm');
              var lt = dayjs(loanTimeHidden.value, 'HH:mm');
              if (rt.isBefore(lt)) {
                // reset return time if invalid
                returnTimeHidden.value = '';
                setReturnTimeVal(null);
              }
            }
          }

          function handleReturnTime(val){
            setReturnTimeVal(val);
            if (returnTimeHidden) returnTimeHidden.value = val ? val.format('HH:mm') : '';
          }

          return React.createElement(Space, { direction: 'horizontal' },
            React.createElement(DatePicker, {
              format: 'DD/MM/YYYY',
              value: returnDateVal,
              disabledDate: disabledReturnDate,
              onChange: handleReturnDate,
              placeholder: 'dd/mm/yyyy'
            }),
            React.createElement(TimePicker, {
              format: 'HH:mm',
              value: returnTimeVal,
              onChange: handleReturnTime,
              placeholder: 'HH:mm'
            })
          );
        };
        var returnRoot = ReactDOM.createRoot(returnContainer);
        returnRoot.render(React.createElement(ReturnPickers));
      }
  });

})();
</script>
@endpush
@endsection
