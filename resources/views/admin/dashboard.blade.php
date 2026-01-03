@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')

<h2 class="fw-bold mb-4 text-white">Dashboard Admin</h2>

<div class="row g-4">

    {{-- Total Alternatif --}}
    <div class="col-md-4">
        <div class="p-4 rounded shadow-sm" style="background:#1f1f1f; border:1px solid #333;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary mb-1">Total Alternatif</h6>
                    <h3 class="fw-bold text-white">{{ $alts }}</h3>
                </div>
                <div class="rounded-circle bg-primary text-white p-3">
                    <i class="bi bi-tablet fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Kriteria --}}
    <div class="col-md-4">
        <div class="p-4 rounded shadow-sm" style="background:#1f1f1f; border:1px solid #333;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary mb-1">Total Kriteria</h6>
                    <h3 class="fw-bold text-white">{{ $criteria }}</h3>
                </div>
                <div class="rounded-circle bg-success text-white p-3">
                    <i class="bi bi-list-check fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Submission --}}
    <div class="col-md-4">
        <div class="p-4 rounded shadow-sm" style="background:#1f1f1f; border:1px solid #333;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary mb-1">Total Submission</h6>
                    <h3 class="fw-bold text-white">{{ $submissions }}</h3>
                </div>
                <div class="rounded-circle bg-warning text-dark p-3">
                    <i class="bi bi-send-check fs-3"></i>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
