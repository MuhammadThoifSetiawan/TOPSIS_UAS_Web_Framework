@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')
<h4>Edit Criteria</h4>
<form action="{{ route('criteria.update',$criterion->id) }}" method="post">@csrf @method('PUT')
  <div class="mb-3"><label>Name</label><input name="name" value="{{ $criterion->name }}" class="form-control" required></div>
  <div class="mb-3"><label>Type</label><select name="type" class="form-select">
    <option value="benefit" {{ $criterion->type=='benefit'?'selected':'' }}>Benefit</option>
    <option value="cost" {{ $criterion->type=='cost'?'selected':'' }}>Cost</option>
  </select></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
