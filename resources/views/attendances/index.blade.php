@extends('layouts.app')
@section('title','Attendance')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2>Attendance</h2><a class="btn btn-primary" href="{{ route('attendances.create') }}">+ Add New</a></div>
<form method="GET" action="{{ route('attendances.index') }}" class="card content-card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label">Employee</label><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Name or employee code"></div>
        <div class="col-md-3"><label class="form-label">Date</label><input type="date" class="form-control" name="date" value="{{ request('date') }}"></div>
        <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">All statuses</option>@foreach(['Present','Absent','Late','Half Day','Leave'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>@endforeach</select></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary">Filter</button><a class="btn btn-outline-secondary" href="{{ route('attendances.index') }}">Reset</a></div>
    </div>
</form>
<div class="card content-card p-3"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Employee</th><th>Date</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Actions</th></tr></thead><tbody>
@forelse($attendances as $item)<tr><td>{{ $item->employee?->full_name }}</td><td>{{ $item->attendance_date }}</td><td>{{ $item->status }}</td><td>{{ $item->check_in }}</td><td>{{ $item->check_out }}</td><td class="text-nowrap"><a class="btn btn-sm btn-warning" href="{{ route('attendances.edit',$item) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('attendances.destroy',$item) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="6" class="text-center">No records found.</td></tr>@endforelse
</tbody></table></div>{{ $attendances->links() }}</div>
@endsection
