@extends('admin.layout')

@section('title', 'Proses Perhitungan TOPSIS')

@section('content')

<h3 class="mb-4">Proses Perhitungan TOPSIS</h3>

<h5>Identitas User</h5>
<div class="card p-3 mb-4">
    <p><b>Nama:</b> {{ $userInput->nama }}</p>
    <p><b>NIM:</b> {{ $userInput->nim }}</p>
    <p><b>Prodi:</b> {{ $userInput->prodi }}</p>
    <p><b>Fakultas:</b> {{ $userInput->fakultas }}</p>
</div>

{{-- Matriks Keputusan --}}
<h5>Matriks Keputusan (A)</h5>
<table class="table table-bordered table-striped mb-4">
    <thead>
        <tr>
            <th>Alternatif</th>
            @foreach($criteria as $c)
                <th>{{ $c->name }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($alternatives as $alt)
            <tr>
                <td>{{ $alt->brand }} {{ $alt->model }}</td>
                @foreach($criteria as $c)
                    <td>{{ $data['A'][$alt->id][$c->id] }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>

{{-- Normalisasi --}}
<h5>Matriks Normalisasi (R)</h5>
<table class="table table-bordered table-striped mb-4">
    <thead>
        <tr>
            <th>Alternatif</th>
            @foreach($criteria as $c)
                <th>{{ $c->name }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($alternatives as $alt)
            <tr>
                <td>{{ $alt->brand }} {{ $alt->model }}</td>
                @foreach($criteria as $c)
                    <td>{{ number_format($data['R'][$alt->id][$c->id], 4) }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>

{{-- Matriks Terbobot --}}
<h5>Matriks Terbobot (V)</h5>
<table class="table table-bordered table-striped mb-4">
    <thead>
        <tr>
            <th>Alternatif</th>
            @foreach($criteria as $c)
                <th>{{ $c->name }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($alternatives as $alt)
            <tr>
                <td>{{ $alt->brand }} {{ $alt->model }}</td>
                @foreach($criteria as $c)
                    <td>{{ number_format($data['V'][$alt->id][$c->id], 4) }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>

{{-- Ideal & Anti Ideal --}}
<h5>Solusi Ideal (+) & Anti Ideal (-)</h5>
<table class="table table-bordered table-striped mb-4">
    <thead>
        <tr>
            <th>Kriteria</th>
            <th>Ideal (+)</th>
            <th>Anti Ideal (-)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($criteria as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ number_format($data['ideal'][$c->id], 4) }}</td>
                <td>{{ number_format($data['anti'][$c->id], 4) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- D+ & D- --}}
<h5>Jarak Solusi Ideal (D+) dan Anti Ideal (D-)</h5>
<table class="table table-bordered table-striped mb-4">
    <thead>
        <tr>
            <th>Alternatif</th>
            <th>D+</th>
            <th>D-</th>
        </tr>
    </thead>
    <tbody>
        @foreach($alternatives as $alt)
            <tr>
                <td>{{ $alt->brand }} {{ $alt->model }}</td>
                <td>{{ number_format($data['Dplus'][$alt->id], 4) }}</td>
                <td>{{ number_format($data['Dminus'][$alt->id], 4) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- C* --}}
<h5>Nilai Preferensi (C*)</h5>
<table class="table table-bordered table-striped mb-5">
    <thead>
        <tr>
            <th>Alternatif</th>
            <th>C*</th>
        </tr>
    </thead>
    <tbody>
        @foreach($alternatives as $alt)
            <tr>
                <td>{{ $alt->brand }} {{ $alt->model }}</td>
                <td>{{ number_format($data['C'][$alt->id], 4) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
