<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- AOS CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; }
    .navbar-custom { background: linear-gradient(90deg, #0d47a1, #1976d2, #42a5f5); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: #fff !important; font-weight: 500; }
    .navbar-custom .nav-link:hover { color: #ffeb3b !important; }
    .profile-img { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 2px solid #fff; transition: transform 0.3s; }
    .profile-img:hover { transform: scale(1.1); }
    .welcome-text { font-weight: 600; font-size: 1rem; color: #fff; }

    .card-custom { border-radius: 15px; padding: 25px; background: #fff; box-shadow: 0 8px 25px rgba(0,0,0,0.1); cursor: pointer; transition: transform 0.3s, box-shadow 0.3s; }
    .card-custom:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .card-title { font-weight: 700; font-size: 1.2rem; color: #0d47a1; }
    .card-number { font-size: 2rem; font-weight: 600; color: #444; }

    .chart-container { width: 100%; }
    canvas { display: block; }
  </style>
</head>
<body>
<!-- Navbar Admin -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
  <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
          <i class="fas fa-university me-2"></i>TAU - Admin
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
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

<!-- Dashboard Cards -->
<main class="container py-5">
  <div class="row g-4">
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
      <div class="card-custom text-center" onclick="location.href='{{ route('admin.dosen.index') }}'">
        <div class="card-title"><i class="fas fa-user-tie me-2"></i>Dosen</div>
        <div class="card-number">{{ $totalDosen }}</div>
      </div>
    </div>
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
      <div class="card-custom text-center" onclick="location.href='{{ route('admin.mahasiswa.index') }}'">
        <div class="card-title"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</div>
        <div class="card-number">{{ $totalMhs }}</div>
      </div>
    </div>
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
      <div class="card-custom text-center" onclick="location.href='{{ route('admin.matakuliah.index') }}'">
        <div class="card-title"><i class="fas fa-book me-2"></i>Mata Kuliah</div>
        <div class="card-number">{{ $totalMatkul }}</div>
      </div>
    </div>
    <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
      <div class="card-custom text-center" onclick="location.href='{{ route('admin.krs.index') }}'">
        <div class="card-title"><i class="fas fa-book-open me-2"></i>KRS</div>
        <div class="card-number">{{ $totalKrs }}</div>
      </div>
    </div>
  </div>

  <!-- Charts -->
  <div class="row mt-5">
    <div class="col-md-6" data-aos="fade-right">
      <div class="card-custom">
        <h5 class="text-center mb-3">Status KRS</h5>
        <div class="chart-wrapper" style="position: relative; height: 300px;">
          <canvas id="donutChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6" data-aos="fade-left">
      <div class="card-custom">
        <h5 class="text-center mb-3">KRS per Mata Kuliah</h5>
        <div class="chart-wrapper" style="position: relative; height: 300px;">
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</main>

@include('layouts.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({ once: true });

  // Donut Chart
  const donutCtx = document.getElementById('donutChart').getContext('2d');
  const donutChart = new Chart(donutCtx, {
    type: 'doughnut',
    data: {
      labels: {!! json_encode($krsStatus->keys()) !!},
      datasets: [{
        data: {!! json_encode($krsStatus->values()) !!},
        backgroundColor: ['#ffc107', '#28a745', '#dc3545']
      }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
  });

  // Bar Chart
  const barCtx = document.getElementById('barChart').getContext('2d');
  const barChart = new Chart(barCtx, {
    type: 'bar',
    data: {
      labels: {!! json_encode($krsPerMatkul->keys()) !!},
      datasets: [{ label: 'Jumlah KRS', data: {!! json_encode($krsPerMatkul->values()) !!}, backgroundColor: '#1976d2' }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true }, x: { ticks: { autoSkip: false } } }
    }
  });
</script>
</body>
</html>
