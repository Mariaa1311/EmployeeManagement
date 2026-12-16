<div class="mb-3">
    <label class="form-label">Employee</label>
    <select name="employee_id" class="form-select" required>
        <option value="">Select Employee</option>

        @foreach($employees as $employee)
            <option value="{{ $employee->id }}"
                @selected(old('employee_id', $attendance->employee_id ?? '') == $employee->id)>
                {{ $employee->employee_code }} - {{ $employee->full_name }}
            </option>
        @endforeach
    </select>
    @error('employee_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Attendance Date</label>
    <input type="date" name="attendance_date"
        class="form-control"
        value="{{ old('attendance_date', isset($attendance) ? $attendance->attendance_date->format('Y-m-d') : date('Y-m-d')) }}"
        required>
    @error('attendance_date')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        @foreach(['Present', 'Absent', 'Late', 'Leave'] as $status)
            <option value="{{ $status }}"
                @selected(old('status', $attendance->status ?? 'Present') == $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Check In</label>
        <input type="time" name="check_in" class="form-control"
            value="{{ old('check_in', isset($attendance) ? $attendance->check_in : '') }}">
        @error('check_in')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Check Out</label>
        <input type="time" name="check_out" class="form-control"
            value="{{ old('check_out', isset($attendance) ? $attendance->check_out : '') }}">
        @error('check_out')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Remarks</label>

    <textarea name="remarks"
              class="form-control"
              rows="3"
              placeholder="Enter additional information">{{ old('remarks', $attendance->remarks ?? '') }}</textarea>

    @error('remarks')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>