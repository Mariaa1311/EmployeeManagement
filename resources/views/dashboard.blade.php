@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h2 class="fw-bold mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
@foreach([['Employees',$employeeCount,'bi-people'],['Departments',$departmentCount,'bi-building'],['Positions',$positionCount,'bi-briefcase'],["Today's Attendance",$todayAttendance,'bi-calendar-check']] as $c)
<div class="col-sm-6 col-xl-3"><div class="card content-card p-3"><div class="text-secondary">{{ $c[0] }}</div><div class="d-flex justify-content-between"><h2>{{ $c[1] }}</h2><i class="bi {{ $c[2] }} fs-1 text-primary"></i></div></div></div>
@endforeach
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card content-card p-3 h-100"><div class="text-secondary">Total payroll - {{ now()->format('F Y') }}</div><h3 class="mb-0">${{ number_format((float)$monthlyPayroll, 2) }}</h3></div></div>
    <div class="col-md-4"><div class="card content-card p-3 h-100"><div class="text-secondary">Paid payroll</div><h3 class="text-success mb-0">${{ number_format((float)$paidPayroll, 2) }}</h3></div></div>
    <div class="col-md-4"><div class="card content-card p-3 h-100"><div class="text-secondary">Pending payroll</div><h3 class="text-warning mb-0">${{ number_format((float)$pendingPayroll, 2) }}</h3></div></div>
</div>
<div class="card content-card p-3"><h5>Recent Employees</h5><div class="table-responsive"><table class="table"><thead><tr><th>Code</th><th>Name</th><th>Department</th><th>Position</th><th>Status</th></tr></thead><tbody>
@forelse($recentEmployees as $e)<tr><td>{{ $e->employee_code }}</td><td>{{ $e->full_name }}</td><td>{{ $e->department?->department_name }}</td><td>{{ $e->position?->position_name }}</td><td>{{ $e->status }}</td></tr>@empty<tr><td colspan="5">No employees found.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
