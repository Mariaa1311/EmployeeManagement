@extends('layouts.app')
@section('title','Add Salary')
@section('content')
<h2 class="mb-3">Add Salary</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('salaries.store') }}">@csrf @include('salaries._form')</form></div>
@endsection
