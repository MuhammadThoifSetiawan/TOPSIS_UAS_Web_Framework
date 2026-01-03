@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')
<h4>Criteria</h4>
<a href="{{ route('criteria.create') }}" class="btn btn-sm btn-primary mb-2">Add Criteria</a>
<table class="table table-striped table-bordered">
  <thead><tr><th>ID</th><th>Name</th><th>Type</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($criteria as $c)
    <tr>
      <td>{{ $c->id }}</td>
      <td>{{ $c->name }}</td>
      <td>{{ $c->type }}</td>
      <td>
        <a href="{{ route('criteria.edit',$c->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('criteria.destroy',$c->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection
