<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar KRS Mahasiswa</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- AOS CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    /* =========================
       Body & Layout
       ========================= */
    html, body { height: 100%; margin: 0; }
    body { 
      display: flex; flex-direction: column; 
      background: linear-gradient(135deg, #dbeafe, #e0f2fe, #f8fafc); 
      font-family: 'Segoe UI', sans-serif; color: #444;
      transition: all 0.3s ease-in-out;
    }
    main { flex: 1; padding: 20px; }

    /* =========================
       Navbar
       ========================= */
    .navbar-custom { 
      background: linear-gradient(90deg, #0d47a1, #1976d2, #42a5f5);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease-in-out;
    }
    .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: #fff !important; font-weight: 500; }
    .navbar-custom .nav-link:hover { color: #ffeb3b !important; }
    .profile-img { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 2px solid #fff; transition: transform 0.3s ease; }
    .profile-img:hover { transform: scale(1.1); }
    .welcome-text { font-weight: 600; font-size: 1rem; color: #fff; }

    /* =========================
       Card
       ========================= */
    .card-custom { 
      width: 100%; border: none; border-radius: 20px; padding: 20px; 
      background: linear-gradient(145deg, #ffffff, #f1f5f9); 
      box-shadow: 0 8px 25px rgba(0,0,0,0.1); 
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-custom:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.15); }
    .card-custom h3 { font-weight: 700; color: #0d47a1; margin-bottom: 20px; }

    /* =========================
       Table
       ========================= */
    .table-custom { width: 100% !important; min-width: 600px; }
    .table-custom th { background: #1976d2; color: #fff; text-align: center; vertical-align: middle; }
    .table-custom td { vertical-align: middle; }

    .badge-status { font-weight: 500; padding: 6px 12px; border-radius: 10px; }
    .badge-status.menunggu { background: #ffc107; color: #fff; }
    .badge-status.disetujui { background: #28a745; color: #fff; }
    .badge-status.ditolak { background: #dc3545; color: #fff; }

    /* =========================
       Buttons
       ========================= */
    .btn-action, .btn-back {
      padding: 10px 20px; border-radius: 10px; font-weight: 600; border: none;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-action { background: linear-gradient(90deg, #1976d2, #42a5f5); color: #fff; }
    .btn-action:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); color: #fff; }
    .btn-back { background: #f44336; color: #fff; }
    .btn-back:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); background: #d32f2f; }
  </style>
</head>
<body>
  <!-- =========================
       Navbar
       ========================= -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">
        <i class="fas fa-university me-2"></i>TAU - KRS
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
              <span class="me-2 welcome-text">{{ Auth::user()->nama_lengkap }}</span>
              <img src="https://i.pravatar.cc/100?u={{ Auth::user()->id }}" alt="Foto Profil" class="profile-img">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <li>
                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- =========================
       Main Content
       ========================= -->
  <main class="container">
    <div class="card-custom" data-aos="fade-up" data-aos-duration="1000">
      <h3><i class="fas fa-book"></i> Daftar KRS Mahasiswa</h3>

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down" data-aos-duration="800">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="table-responsive" data-aos="fade-up" data-aos-duration="1000">
        <table class="table table-bordered table-hover table-custom align-middle">
          <thead>
            <tr>
              <th class="text-center">No</th>
              <th>Kode MK</th>
              <th>Nama Mata Kuliah</th>
              <th class="text-center">SKS</th>
              <th class="text-center">Status</th>
              <th>Tanggal Pengajuan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($krs as $index => $item)
            <tr data-aos="fade-up" data-aos-duration="800" data-aos-delay="{{ $index * 50 }}">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-center">{{ $item->matakuliah->nama_mk ?? '-' }}</td>
              <td class="text-center">{{ $item->matakuliah->sks ?? '-' }}</td>
              <td class="text-center">{{ $item->sks }}</td>
              <td class="text-center">
                <span class="badge-status {{ $item->status }}">{{ ucfirst($item->status) }}</span>
              </td>
              <td>{{ $item->tanggal_pengajuan }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2" data-aos="fade-up" data-aos-duration="1000">
        <h5>Total SKS: <strong>{{ $totalSks }}</strong></h5>
        <div class="d-flex gap-2 flex-wrap">
          <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
          <a href="{{ route('mahasiswa.cetak_krs') }}" class="btn btn-action" target="_blank">
            <i class="fas fa-print"></i> Cetak KRS (PDF)
          </a>
        </div>
      </div>
    </div>
  </main>

  <!-- =========================
       Footer
       ========================= -->
  @include('layouts.footer')

  <!-- Bootstrap & AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ once: true });
  </script>
</body>
</html>
