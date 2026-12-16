@extends('layouts.app')
@section('title','Add Employee')
@section('content')
<h2 class="mb-3">Add Employee</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('employees.store') }}">@csrf @include('employees._form')</form></div>
@endsection
