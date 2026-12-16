@extends('layouts.app')
@section('title','Edit Salary')
@section('content')
<h2 class="mb-3">Edit Salary</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('salaries.update',$salary) }}">@csrf @method('PUT')@include('salaries._form')</form></div>
@endsection
