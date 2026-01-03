@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')
<h4>Manage Alternative Values</h4>
<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Alternative</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($alternatives as $alt)
      <tr>
        <td>{{ $alt->id }}</td>
        <td>{{ $alt->brand }}</td>
        <td>{{ $alt->model }}</td>
        <td><a href="{{ route('admin.values.edit',$alt->id) }}" class="btn btn-sm btn-primary">Edit Values</a></td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
