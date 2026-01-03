@extends('admin.layout')

@section('title', 'Judul Halaman')

@section('content')
<h4>Edit Values - {{ $alternative->name }}</h4>
<form action="{{ route('admin.values.update', $alternative->id) }}" method="post">@csrf
 @foreach($criteria as $c)
    <div class="mb-3">
        <label>{{ $c->name }}</label>
        <input type="number" step="0.01" class="form-control"
               name="values[{{ $c->id }}]"
               value="{{ $values[$c->id]->value ?? '' }}">
    </div>
@endforeach

  <button class="btn btn-primary">Save Values</button>
</form>
@endsection
