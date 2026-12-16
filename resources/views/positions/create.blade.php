@extends('layouts.app')
@section('title','Add Position')
@section('content')
<h2 class="mb-3">Add Position</h2>
<div class="card content-card p-4"><form method="POST" action="{{ route('positions.store') }}">@csrf @include('positions._form')</form></div>
@endsection
