@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')
<h4>Edit Alternative</h4>
<form action="{{ route('alternatives.update',$alternative->id) }}" method="post">@csrf @method('PUT')
  <input type="text" name="brand" value="{{ $alternative->brand }}">
  <input type="text" name="model" value="{{ $alternative->model }}">
  <button class="btn btn-primary">Save</button>
</form>
@endsection
