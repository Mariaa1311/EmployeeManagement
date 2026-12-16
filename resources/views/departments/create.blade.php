@extends('layouts.app')
@section('title','Add Department')
@section('content')
<h2 class="mb-3">Add Department</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('departments.store') }}">@csrf @include('departments._form')</form></div>
@endsection
