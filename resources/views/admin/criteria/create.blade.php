@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')
<h4>Create Criteria</h4>
<form action="{{ route('criteria.store') }}" method="post">@csrf
  <div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label>Type</label><select name="type" class="form-select"><option value="benefit">Benefit</option><option value="cost">Cost</option></select></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
