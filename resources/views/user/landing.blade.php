<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK TOPSIS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero-section {
            background: linear-gradient(120deg, #0d6efd, #1e73ff);
            padding: 100px 0;
            color: white;
        }
        .hero-title {
            font-size: 2.8rem;
            font-weight: 700;
        }
        .hero-sub {
            font-size: 1.2rem;
            opacity: .9;
        }
        .hero-btn {
            background: white;
            color: #0d6efd;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
        }
        .hero-btn:hover {
            background: #f2f2f2;
        }
        .feature-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: .3s;
        }
        .feature-box:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body style="background:#f7f7f7">

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h1 class="hero-title"> SPK TOPSIS</h1>
                    <p class="hero-sub">Sistem Pendukung Keputusan dengan metode TOPSIS </p>

                    <a href="{{ route('user.form') }}">
                        <button class="hero-btn mt-3">Mulai Sekarang</button>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- FITUR -->
   <div class="container mt-5">

    <h3 class="text-center fw-bold mb-4">Anggota Kelompok</h3>

    <div class="row g-4 justify-content-center">

        <div class="col-md-3">
            <div class="feature-box text-center">
                <h5 class="fw-bold">👤 Thoif</h5>
                
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-box text-center">
                <h5 class="fw-bold">👤 Nata</h5>
                 
            </div>
        </div>

        

    
    </div>
</div>
    

    <!-- FOOTER -->
    <footer class="text-center text-muted py-4 mt-5">
        © 2025 TOPSIS Decision Support System
    </footer>

</body>
</html>
