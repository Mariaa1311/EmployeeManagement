
@php
    $currentEmployee = $employee ?? null;
    $isEdit = $currentEmployee !== null;
@endphp

<form action="{{ $isEdit
    ? route('employees.update', $currentEmployee->id)
    : route('employees.store') }}"
      method="POST">

    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">

        <!-- Employee Code -->
        <div class="col-md-6">
            <label class="form-label">
                Employee Code <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="employee_code"
                   class="form-control @error('employee_code') is-invalid @enderror"
                   value="{{ old('employee_code', $currentEmployee?->employee_code) }}"
                   placeholder="EMP001"
                   required>

            @error('employee_code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- First Name -->
        <div class="col-md-6">
            <label class="form-label">
                First Name <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="first_name"
                   class="form-control @error('first_name') is-invalid @enderror"
                   value="{{ old('first_name', $currentEmployee?->first_name) }}"
                   required>

            @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Last Name -->
        <div class="col-md-6">
            <label class="form-label">
                Last Name <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="last_name"
                   class="form-control @error('last_name') is-invalid @enderror"
                   value="{{ old('last_name', $currentEmployee?->last_name) }}"
                   required>

            @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Gender -->
        <div class="col-md-6">
            <label class="form-label">
                Gender <span class="text-danger">*</span>
            </label>

            <select name="gender"
                    class="form-select @error('gender') is-invalid @enderror"
                    required>

                <option value="">Select Gender</option>

                @foreach(['Male', 'Female', 'Other'] as $gender)
                    <option value="{{ $gender }}"
                        @selected(old('gender', $currentEmployee?->gender) == $gender)>
                        {{ $gender }}
                    </option>
                @endforeach

            </select>

            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Date of Birth -->
        <div class="col-md-6">
            <label class="form-label">Date of Birth</label>

            <input type="date"
                   name="date_of_birth"
                   class="form-control @error('date_of_birth') is-invalid @enderror"
                   value="{{ old('date_of_birth', $currentEmployee?->date_of_birth?->format('Y-m-d')) }}">

            @error('date_of_birth')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="col-md-6">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>

            <input type="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $currentEmployee?->email) }}"
                   required>

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Phone -->
        <div class="col-md-6">
            <label class="form-label">Phone</label>

            <input type="text"
                   name="phone"
                   class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', $currentEmployee?->phone) }}">

            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Address -->
        <div class="col-md-6">
            <label class="form-label">Address</label>

            <textarea name="address"
                      class="form-control @error('address') is-invalid @enderror"
                      rows="2">{{ old('address', $currentEmployee?->address) }}</textarea>

            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Department -->
        <div class="col-md-6">
            <label class="form-label">
                Department <span class="text-danger">*</span>
            </label>

            <select name="department_id"
                    id="department_id"
                    class="form-select @error('department_id') is-invalid @enderror"
                    required>

                <option value="">Select Department</option>

                @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        @selected(old('department_id', $currentEmployee?->department_id) == $department->id)>
                        {{ $department->department_name }}
                    </option>
                @endforeach

            </select>

            @error('department_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Position -->
        <div class="col-md-6">
            <label class="form-label">
                Position <span class="text-danger">*</span>
            </label>

            <select name="position_id"
                    id="position_id"
                    class="form-select @error('position_id') is-invalid @enderror"
                    required>

                <option value="">Select Position</option>

                @foreach($positions as $position)
                    <option value="{{ $position->id }}"
                            data-department="{{ $position->department_id }}"
                        @selected(old('position_id', $currentEmployee?->position_id) == $position->id)>
                        {{ $position->position_name }}
                    </option>
                @endforeach

            </select>

            @error('position_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Hire Date -->
        <div class="col-md-6">
            <label class="form-label">
                Hire Date <span class="text-danger">*</span>
            </label>

            <input type="date"
                   name="hire_date"
                   class="form-control @error('hire_date') is-invalid @enderror"
                   value="{{ old('hire_date', $currentEmployee?->hire_date?->format('Y-m-d')) }}"
                   required>

            @error('hire_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Salary -->
        <div class="col-md-6">
            <label class="form-label">
                Monthly Salary ($) <span class="text-danger">*</span>
            </label>

            <input type="number"
                   name="salary"
                   class="form-control @error('salary') is-invalid @enderror"
                   value="{{ old('salary', $currentEmployee?->salary ?? 0) }}"
                   min="0"
                   step="0.01"
                   required>

            @error('salary')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Status -->
        <div class="col-md-6">
            <label class="form-label">
                Status <span class="text-danger">*</span>
            </label>

            <select name="status"
                    class="form-select @error('status') is-invalid @enderror"
                    required>

                <option value="Active"
                    @selected(old('status', $currentEmployee?->status ?? 'Active') == 'Active')>
                    Active
                </option>

                <option value="Inactive"
                    @selected(old('status', $currentEmployee?->status) == 'Inactive')>
                    Inactive
                </option>

            </select>

            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>

    <hr class="my-4">

    <div class="d-flex justify-content-end gap-2">

        <a href="{{ route('employees.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Cancel
        </a>

        <button type="submit" class="btn btn-primary">

            <i class="bi bi-save"></i>

            {{ $isEdit ? 'Update Employee' : 'Save Employee' }}

        </button>

    </div>

</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const department = document.getElementById('department_id');
        const position = document.getElementById('position_id');

        function filterPositions() {

            const departmentId = department.value;
            let selectedStillValid = false;

            Array.from(position.options).forEach(function (option) {

                if (option.value === '') {
                    option.hidden = false;
                    return;
                }

                const matches = option.dataset.department === departmentId;

                option.hidden = !matches;

                if (option.value === position.value && matches) {
                    selectedStillValid = true;
                }

            });

            if (!selectedStillValid) {
                position.value = '';
            }
        }

        department.addEventListener('change', filterPositions);

        filterPositions();

    });
</script>
@endpush
