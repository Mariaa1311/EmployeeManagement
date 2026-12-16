@extends('layouts.app')
@section('title','Positions')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2>Positions</h2><a class="btn btn-primary" href="{{ route('positions.create') }}">+ Add New</a></div>
<div class="card content-card p-3"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Position</th><th>Department</th><th>Description</th><th>Employees</th><th>Actions</th></tr></thead><tbody>
@forelse($positions as $item)<tr><td>{{ $item->position_name }}</td><td>{{ $item->department?->department_name }}</td><td>{{ $item->description }}</td><td>{{ $item->employees_count }}</td><td class="text-nowrap"><a class="btn btn-sm btn-warning" href="{{ route('positions.edit',$item) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('positions.destroy',$item) }}" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="5" class="text-center">No records found.</td></tr>@endforelse
</tbody></table></div>{{ $positions->links() }}</div>
@endsection
