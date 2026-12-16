@extends('layouts.app')
@section('title','Edit Position')
@section('content')
<h2 class="mb-3">Edit Position</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('positions.update',$position) }}">@csrf @method('PUT')@include('positions._form')</form></div>
@endsection
