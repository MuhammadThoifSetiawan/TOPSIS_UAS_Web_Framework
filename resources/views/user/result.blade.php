@extends('user.layout')

@section('title', 'Hasil Rekomendasi')

@section('content')
<h3 class="mb-3">Hasil Rekomendasi Tablet Terbaik</h3>

<div class="card p-3 mb-3">
    <p><b>Nama:</b> {{ $userInput->nama }}</p>
    <p><b>NIM:</b> {{ $userInput->nim }}</p>
    <p><b>Prodi:</b> {{ $userInput->prodi }}</p>
    <p><b>Fakultas:</b> {{ $userInput->fakultas }}</p>
</div>

 <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Alternatif</th>
                <th>Nilai Preferensi (C*)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($results as $r)
                <tr>
                    <td>{{ $r->rank }}</td>

                    <td>
                        {{ $r->alternative->brand }}
                        {{ $r->alternative->model }}
                    </td>

                    <td>{{ number_format($r->c_value, 5) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('user.form') }}" class="btn btn-primary mt-3">Hitung Ulang</a>
</div>
@endsection
