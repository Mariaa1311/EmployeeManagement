@extends('layouts.app')
@section('title','Add Attendance')
@section('content')
<h2 class="mb-3">Add Attendance</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('attendances.store') }}">@csrf @include('attendances._form')</form></div>
@endsection
