<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard KRS</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- AOS CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    /* =========================
       Body & Layout
       ========================= */
    html, body { height: 100%; }
    body { 
      display: flex;
      flex-direction: column;
      background: linear-gradient(135deg, #dbeafe, #e0f2fe, #f8fafc); 
      font-family: 'Segoe UI', sans-serif;
      color: #444;
      transition: all 0.3s ease-in-out;
    }
    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
    }

    /* =========================
       Navbar
       ========================= */
    .navbar-custom { 
      background: linear-gradient(90deg, #0d47a1, #1976d2, #42a5f5);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease-in-out;
    }
    .navbar-custom .navbar-brand, 
    .navbar-custom .nav-link { 
      color: #fff !important; 
      font-weight: 500;
    }
    .navbar-custom .nav-link:hover { color: #ffeb3b !important; }
    .profile-img { 
      width: 40px; height: 40px; object-fit: cover; border-radius: 50%; 
      border: 2px solid #fff; transition: transform 0.3s ease;
    }
    .profile-img:hover { transform: scale(1.1); }
    .welcome-text { font-weight: 600; font-size: 1rem; color: #fff; }

    /* =========================
       Card
       ========================= */
    .card-custom {
      max-width: 700px;
      width: 100%;
      border: none;
      border-radius: 20px;
      padding: 40px;
      background: linear-gradient(145deg, #ffffff, #f1f5f9);
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: transform .3s ease, box-shadow .3s ease;
    }
    .card-custom:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 28px rgba(0,0,0,0.15);
    }
    .card-custom h3 { font-weight: 700; color: #0d47a1; margin-bottom: 20px; }
    .card-custom p { font-size: 1.05rem; color: #555; }

    /* =========================
       Buttons
       ========================= */
    .btn-action {
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 600;
      background: linear-gradient(90deg, #1976d2, #42a5f5);
      color: #fff;
      border: none;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-action i { margin-right: 8px; }
    .btn-action:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      color: #fff;
    }
    .btn-warning.btn-action {
      background: linear-gradient(90deg, #f59e0b, #facc15);
      color: #fff;
    }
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
  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8" data-aos="fade-up" data-aos-duration="1000">
        <div class="card-custom text-center">
          <h3 class="mb-3" data-aos="fade-up" data-aos-duration="800">
            Selamat datang, {{ Auth::user()->nama_lengkap }}
          </h3>
          <p class="text-muted mb-4" data-aos="fade-up" data-aos-duration="800">
            Silakan pilih menu berikut untuk melanjutkan pengisian KRS semester ini.
          </p>
          <div class="d-flex justify-content-center gap-3 flex-wrap" data-aos="fade-up" data-aos-duration="1000">
            <a href="{{ route('mahasiswa.ambil_krs') }}" class="btn btn-primary btn-action" data-aos="zoom-in" data-aos-duration="600">
              <i class="fas fa-plus-circle"></i> Ambil KRS
            </a>
            <a href="{{ route('mahasiswa.tampil_krs') }}" class="btn btn-warning btn-action" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">
              <i class="fas fa-list"></i> Lihat KRS
            </a>
          </div>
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
