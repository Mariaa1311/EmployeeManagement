
@extends('layouts.app')

@section('title', 'Position Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title">Position Details</h2>
        <p class="text-muted">View job position information.</p>
    </div>

    <div>
        <a href="{{ route('positions.edit', $position->id) }}"
           class="btn btn-warning">Edit</a>

        <a href="{{ route('positions.index') }}"
           class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">

        <h4>{{ $position->position_name }}</h4>

        <p class="text-muted">
            Department: {{ $position->department->department_name }}
        </p>

        <p>
            {{ $position->description ?? 'No description available.' }}
        </p>

        <hr>

        <h5>Employees in this Position</h5>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Employee Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($position->employees as $employee)
                        <tr>
                            <td>{{ $employee->employee_code }}</td>
                            <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>
                                <span class="badge {{ $employee->status == 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $employee->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                No employees assigned to this position.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
