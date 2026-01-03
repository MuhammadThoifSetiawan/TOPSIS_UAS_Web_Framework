<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="/admin">ADMIN PANEL</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/admin">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/alternatives">Alternatif</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/criteria">Kriteria</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/admin/values">Nilai Alternatif</a>
                </li>

                <li class="nav-item">
                      <a class="nav-link" href="{{ route('criteria.weight.edit') }}">Bobot Kriteria</a>
                </li>

                <li class="nav-item">
                      <a class="nav-link" href="{{ route('admin.submissions.index') }}">Submission</a>
                </li>

                



            </ul>

            <form method="POST" action="/logout" class="d-flex">
                @csrf
                <button class="btn btn-light">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
