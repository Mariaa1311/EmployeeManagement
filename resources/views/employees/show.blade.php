
@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="page-title">Employee Details</h2>
        <p class="text-muted mb-0">
            View complete employee information.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('employees.edit', $employee->id) }}"
           class="btn btn-warning">
            <i class="bi bi-pencil"></i>
            Edit
        </a>

        <a href="{{ route('employees.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-header bg-white py-3">

        <h5 class="mb-0">
            <i class="bi bi-person-circle"></i>
            {{ $employee->first_name }}
            {{ $employee->last_name }}
        </h5>

    </div>

    <div class="card-body p-4">

        <div class="row g-4">

            <div class="col-md-6">
                <strong>Employee Code</strong>
                <p>{{ $employee->employee_code }}</p>
            </div>

            <div class="col-md-6">
                <strong>Full Name</strong>
                <p>
                    {{ $employee->first_name }}
                    {{ $employee->last_name }}
                </p>
            </div>

            <div class="col-md-6">
                <strong>Gender</strong>
                <p>{{ $employee->gender }}</p>
            </div>

            <div class="col-md-6">
                <strong>Date of Birth</strong>
                <p>
                    {{ $employee->date_of_birth?->format('d M Y') ?? 'N/A' }}
                </p>
            </div>

            <div class="col-md-6">
                <strong>Email</strong>
                <p>{{ $employee->email }}</p>
            </div>

            <div class="col-md-6">
                <strong>Phone</strong>
                <p>{{ $employee->phone ?? 'N/A' }}</p>
            </div>

            <div class="col-md-6">
                <strong>Department</strong>
                <p>{{ $employee->department->department_name }}</p>
            </div>

            <div class="col-md-6">
                <strong>Position</strong>
                <p>{{ $employee->position->position_name }}</p>
            </div>

            <div class="col-md-6">
                <strong>Hire Date</strong>
                <p>{{ $employee->hire_date->format('d M Y') }}</p>
            </div>

            <div class="col-md-6">
                <strong>Monthly Salary</strong>
                <p>${{ number_format($employee->salary, 2) }}</p>
            </div>

            <div class="col-md-6">
                <strong>Status</strong>
                <p>
                    @if($employee->status == 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </p>
            </div>

            <div class="col-md-6">
                <strong>Address</strong>
                <p>{{ $employee->address ?? 'N/A' }}</p>
            </div>

        </div>

    </div>

</div>

@endsection
