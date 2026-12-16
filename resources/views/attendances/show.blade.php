@extends('layouts.app')

@section('title', 'Attendance Details')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Attendance Details</h4>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Employee</th>
                    <td>{{ $attendance->employee->full_name ?? 'Employee unavailable' }}</td>
                </tr>

                <tr>
                    <th>Employee Code</th>
                    <td>{{ $attendance->employee->employee_code ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Attendance Date</th>
                    <td>{{ $attendance->attendance_date->format('d M Y') }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>{{ $attendance->status }}</td>
                </tr>

                <tr>
                    <th>Check In</th>
                    <td>{{ $attendance->check_in ?: '-' }}</td>
                </tr>

                <tr>
                    <th>Check Out</th>
                    <td>{{ $attendance->check_out ?: '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('attendances.index') }}"
               class="btn btn-secondary">Back</a>

            <a href="{{ route('attendances.edit', $attendance->id) }}"
               class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsectionv