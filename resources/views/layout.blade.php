<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengajuan Paspor</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Latar belakang yang lembut, bukan putih polos */
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #444;
        }

        /* Styling Header Programmer */
        .header-info {
            background: white;
            padding: 20px 0;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }

        /* Navigasi yang lebih modern (seperti tabs) */
        .nav-link-custom {
            color: #555;
            font-weight: 600;
            margin-right: 15px;
            padding: 8px 15px;
            border-radius: 30px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
             background-color: #e2e6ea;
             color: #0d6efd;
        }

        /* --- INI KUNCINYA: CARD SYSTEM --- */
        /* Membungkus konten dalam kotak putih dengan bayangan halus */
        .card-custom {
            background: #fff;
            border-radius: 12px; /* Sudut membulat */
            border: none; /* Hilangkan border bawaan */
            box-shadow: 0 5px 20px rgba(0,0,0,0.05); /* Bayangan elegan */
            padding: 25px;
            margin-bottom: 30px;
        }

        /* Judul Section yang lebih rapi */
        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f2f5;
            position: relative;
        }
        /* Aksen garis biru kecil di bawah judul */
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: #0d6efd;
        }

        /* Input form yang lebih bersih */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
            background-color: #fcfcfc;
        }
        .form-control:focus {
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        }

        /* Tabel yang lebih modern */
        .table-custom thead th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        .table-custom tbody td {
            vertical-align: middle; /* Teks di tengah vertikal */
        }
    </style>
</head>
<body>

    <div class="header-info">
        <div class="container">
            <h3 class="fw-bold text-dark mb-1">PENGAJUAN PASPOR</h3>
            <h6 class="text-muted mb-2">Kantor Imigrasi Cabang</h6>
            
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="bi bi-person-circle me-1"></i> Programmer: <strong>Muhammad Rifqi Saifulloh - 221011400528</strong>
            </span>
        </div>
    </div>

    <div class="container pb-5">
        <div class="mb-4 d-flex">
            <a href="{{ url('/') }}" class="nav-link-custom {{ Request::is('/') ? 'active' : '' }}">
                <i class="bi bi-journal-text me-1"></i> Daftar
            </a>
            <a href="{{ url('/daftar-ulang') }}" class="nav-link-custom {{ Request::is('daftar-ulang') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check me-1"></i> Daftar Ulang
            </a>
            <a href="{{ url('/pengurusan') }}" class="nav-link-custom {{ Request::is('pengurusan') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Pengurusan
            </a>
        </div>

        @yield('content')
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>