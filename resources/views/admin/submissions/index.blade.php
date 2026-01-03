@extends('admin.layout')

@section('title', 'Submission')

@section('content')

<h3 class="mb-4">Submission User</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($submissions as $s)
        <tr>
            <td>{{ $s->nama }}</td>
            <td>{{ $s->nim }}</td>
            <td>{{ $s->prodi }}</td>
            <td>
                <a href="{{ route('admin.topsis.process', $s->id) }}" class="btn btn-info btn-sm">
                    Lihat Proses
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


@endsection
