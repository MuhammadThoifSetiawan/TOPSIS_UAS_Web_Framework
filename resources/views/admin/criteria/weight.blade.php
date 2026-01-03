@extends('admin.layout')

@section('title', 'Atur Bobot Kriteria')

@section('content')
<div class="card p-4">

    <h3 class="mb-3">Atur Bobot Preferensi Kriteria</h3>
    <p class="text-muted">Total bobot harus <b>100%</b>. Bobot ini digunakan untuk perhitungan TOPSIS.</p>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('criteria.weight.update') }}">
        @csrf

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Kriteria</th>
                    <th>Tipe</th>
                    <th>Bobot (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($criteria as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->type }}</td>
                    <td>
                        <input type="number" 
                               name="weight[{{ $c->id }}]" 
                               class="form-control" 
                               min="0" 
                               max="100"
                               value="{{ $c->weight }}"
                               required>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button class="btn btn-primary mt-3">Simpan Bobot</button>

    </form>
</div>
@endsection
