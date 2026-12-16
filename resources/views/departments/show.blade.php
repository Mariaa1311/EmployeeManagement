
@extends('layouts.app')

@section('title', 'Department Details')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <div>
        <h2 class="page-title">Department Details</h2>
        <p class="text-muted">View department information.</p>
    </div>

    <div>
        <a href="{{ route('departments.edit', $department->id) }}"
           class="btn btn-warning">Edit</a>

        <a href="{{ route('departments.index') }}"
           class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <h4>{{ $department->department_name }}</h4>

        <p class="text-muted">
            {{ $department->description ?? 'No description available.' }}
        </p>

        <hr>

        <div class="row">
            <div class="col-md-6">
                <h6>Number of Employees</h6>
                <h3 class="text-primary">{{ $department->employees->count() }}</h3>
            </div>

            <div class="col-md-6">
                <h6>Number of Positions</h6>
                <h3 class="text-success">{{ $department->positions->count() }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Employees in this Department</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Employee Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>
                </tr>
            </thead>

            <tbody>
                @forelse($department->employees as $employee)
                    <tr>
                        <td>{{ $employee->employee_code }}</td>
                        <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->position->position_name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No employees assigned.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
