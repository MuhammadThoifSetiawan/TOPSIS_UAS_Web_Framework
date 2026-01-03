@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')

<h4>Create Alternative</h4>
<form action="{{ route('alternatives.store') }}" method="post">@csrf
  <div class="mb-3"><label>Brand</label><input name="brand" class="form-control" required></div>
  <div class="mb-3"><label>Model</label><input name="model" class="form-control" required></div>
  <div class="mb-3"><label>Locked</label><select name="locked" class="form-select"><option value="1">Yes</option><option value="0">No</option></select></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
