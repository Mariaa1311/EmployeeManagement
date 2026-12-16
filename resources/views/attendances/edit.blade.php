@extends('layouts.app')
@section('title','Edit Attendance')
@section('content')
<h2 class="mb-3">Edit Attendance</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('attendances.update',$attendance) }}">@csrf @method('PUT')@include('attendances._form')</form></div>
@endsection
