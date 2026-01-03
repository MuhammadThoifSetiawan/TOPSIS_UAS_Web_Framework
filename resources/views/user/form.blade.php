@extends('user.layout')

@section('title', 'Form Penilaian')

@section('content')

<h3 class="mb-3">Form Penilaian Tablet</h3>

<form action="{{ route('user.process') }}" method="POST">
    @csrf

    <div class="card p-3 mb-3">
        <h5>Identitas</h5>
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Prodi</label>
            <input type="text" name="prodi" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Fakultas</label>
            <input type="text" name="fakultas" class="form-control" required>
        </div>
    </div>

    <div class="card p-3 mb-4">
    <h5>Daftar Tablet yang Akan Dibandingkan</h5>

    <table class="table table-striped table-bordered mt-3">
        <thead>
            <tr>
                <th>Brand</th>
                <th>Model</th>
                <th>Harga</th>
                <th>Layar (inch)</th>
                <th>Baterai (mAh)</th>
                <th>CPU (GHz)</th>
                <th>RAM (GB)</th>
                <th>Storage (GB)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alternatives as $alt)
            <tr>
                <td>{{ $alt->brand }}</td>
                <td>{{ $alt->model }}</td>

                {{-- mengambil nilai dari tabel alternative_values --}}
                <td>{{ number_format($alt->values->where('criteria_id', 1)->first()->value ?? 0) }}</td>
                <td>{{ $alt->values->where('criteria_id', 2)->first()->value ?? '-' }}</td>
                <td>{{ $alt->values->where('criteria_id', 3)->first()->value ?? '-' }}</td>
                <td>{{ $alt->values->where('criteria_id', 4)->first()->value ?? '-' }}</td>
                <td>{{ $alt->values->where('criteria_id', 5)->first()->value ?? '-' }}</td>
                <td>{{ $alt->values->where('criteria_id', 6)->first()->value ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


    {{-- PENILAIAN USER --}}
    @foreach($criteria as $c)
        <div class="card p-3 mb-4">
            <h5 class="fw-bold">{{ $c->name }}</h5>

            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Alternatif</th>
                        <th class="text-center">Sangat Rendah</th>
                        <th class="text-center">Rendah</th>
                        <th class="text-center">Sedang</th>
                        <th class="text-center">Tinggi</th>
                        <th class="text-center">Sangat Tinggi</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($alternatives as $alt)
                    <tr>
                        <td>{{ $alt->brand }} {{ $alt->model }}</td>

                        @php
                            $categories = [
                                "Sangat Rendah" => 1,
                                "Rendah" => 2,
                                "Sedang" => 3,
                                "Tinggi" => 4,
                                "Sangat Tinggi" => 5,
                            ];
                        @endphp

                        @foreach($categories as $label => $value)
                            <td class="text-center">
                                <input type="radio" 
                                       name="penilaian[{{ $alt->id }}][{{ $c->id }}]"
                                       value="{{ $value }}"
                                       required>
                                <div class="small text-muted">{{ $label }}</div>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    @endforeach

    <button class="btn btn-primary mt-3">Proses</button>
</form>


@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif


@endsection
