@extends('layouts.app')
@section('title','Edit Employee')
@section('content')
<h2 class="mb-3">Edit Employee</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('employees.update',$employee) }}">@csrf @method('PUT')@include('employees._form')</form></div>
@endsection
