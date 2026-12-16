<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Employee Management System')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9}.sidebar{min-height:calc(100vh - 56px);background:#172554}.sidebar a{color:#dbeafe;text-decoration:none;display:block;padding:11px 16px;border-radius:7px;margin:3px 8px}.sidebar a:hover{background:#1e40af;color:white}.content-card{border:0;border-radius:12px;box-shadow:0 2px 12px #0f172a0d}.table thead th{background:#f1f5f9;white-space:nowrap}
</style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary px-3"><a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="bi bi-people-fill me-2"></i>Employee Management</a><div class="d-flex align-items-center gap-3 text-white"><span>{{ auth()->user()->name ?? 'User' }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-light">Logout</button></form></div></nav>
<div class="container-fluid"><div class="row">
<aside class="col-md-2 sidebar py-3">
<a href="{{ route('dashboard') }}">Dashboard</a>
@if(in_array(auth()->user()->role, ['admin','hr']))
<a href="{{ route('employees.index') }}">Employees</a><a href="{{ route('departments.index') }}">Departments</a><a href="{{ route('positions.index') }}">Positions</a><a href="{{ route('attendances.index') }}">Attendance</a><a href="{{ route('reports.attendance') }}">Attendance Report</a>
@endif
@if(in_array(auth()->user()->role, ['admin','accountant']))<a href="{{ route('salaries.index') }}">Salary & Payroll</a>@endif
<div class="text-white-50 small px-3 mt-4">Signed in as: {{ ucfirst(auth()->user()->role) }}</div>
</aside>
<main class="col-md-10 p-4">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body></html>
