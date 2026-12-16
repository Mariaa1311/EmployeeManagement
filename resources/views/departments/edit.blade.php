@extends('layouts.app')
@section('title','Edit Department')
@section('content')
<h2 class="mb-3">Edit Department</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('departments.update',$department) }}">@csrf @method('PUT')@include('departments._form')</form></div>
@endsection
