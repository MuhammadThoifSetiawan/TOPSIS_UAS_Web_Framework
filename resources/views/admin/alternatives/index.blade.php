@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')
<h4>Alternatives</h4>
<a href="{{ route('alternatives.create') }}" class="btn btn-sm btn-primary mb-2">Add Alternative</a>
<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Brand</th><th>Model</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($alts as $a)
    <tr>
      <td>{{ $a->id }}</td>
      <td>{{ $a->brand }}</td>
      <td>{{ $a->model }}</td>
      <td>
        <a href="{{ route('alternatives.edit',$a->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('alternatives.destroy',$a->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection
