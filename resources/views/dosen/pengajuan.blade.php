<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengajuan KRS Mahasiswa</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <!-- AOS CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #dbeafe, #e0f2fe, #f8fafc);
      color: #444;
    }
    .navbar-custom {
      background: linear-gradient(90deg, #0d47a1, #1976d2, #42a5f5);
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .navbar-custom .navbar-brand,
    .navbar-custom .nav-link { color: #fff !important; font-weight: 500; }
    .navbar-custom .nav-link:hover { color: #ffeb3b !important; }
    .profile-img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid #fff; transition: transform 0.3s ease; }
    .profile-img:hover { transform: scale(1.1); }

    .card-custom {
      max-width: 1100px;
      margin: 20px auto;
      padding: 30px;
      border-radius: 20px;
      background: linear-gradient(145deg, #ffffff, #f1f5f9);
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: transform .3s ease, box-shadow .3s ease;
    }
    .card-custom:hover { transform: translateY(-6px); box-shadow: 0 12px 28px rgba(0,0,0,0.15); }
    .card-custom h3 { color: #0d47a1; font-weight: 700; margin-bottom: 20px; }

    .btn-action {
      padding: 8px 18px;
      border-radius: 12px;
      font-weight: 600;
      color: #fff;
      border: none;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-success.btn-action { background: linear-gradient(90deg, #28a745, #5cd65c); }
    .btn-warning.btn-action { background: linear-gradient(90deg, #f59e0b, #facc15); color: #000; }
    .btn-secondary.btn-action { background: linear-gradient(90deg, #6c757d, #adb5bd); }
    .btn-action:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }

    table tbody tr:hover { background-color: rgba(0,123,255,0.1); }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#"><i class="fas fa-university me-2"></i>TAU - KRS</a>
      <div class="d-flex align-items-center">
        <span class="me-2 text-white fw-semibold">{{ Auth::user()->nama_lengkap }}</span>
        <img src="https://i.pravatar.cc/100?u={{ Auth::user()->id }}" alt="Foto Profil" class="profile-img">
      </div>
    </div>
  </nav>

  <!-- Content -->
  <main class="container py-5">

    <div class="card-custom" data-aos="fade-up" data-aos-duration="1000">
      <h3 data-aos="fade-up" data-aos-duration="800">Daftar Pengajuan KRS Mahasiswa</h3>

      @if(session('success'))
          <div class="alert alert-success" data-aos="fade-down">{{ session('success') }}</div>
      @endif
      @if(session('error'))
          <div class="alert alert-danger" data-aos="fade-down">{{ session('error') }}</div>
      @endif

      @if($pengajuan->isEmpty())
          <p class="text-center" data-aos="fade-up">Belum ada pengajuan KRS dari mahasiswa.</p>
      @else
        <div class="table-responsive" data-aos="fade-up" data-aos-duration="800">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Mahasiswa</th>
                <th>Mata Kuliah</th>
                <th>Status</th>
                <th>Tanggal Pengajuan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pengajuan as $index => $krs)
              <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $krs->mahasiswa->nama_lengkap ?? '-' }}</td>
                <td>{{ $krs->matakuliah->nama_mk ?? '-' }}</td>
                <td>
                  @if($krs->status == 'disetujui')
                      <span class="badge bg-success">Disetujui</span>
                  @elseif($krs->status == 'ditolak')
                      <span class="badge bg-danger">Ditolak</span>
                  @else
                      <span class="badge bg-warning text-dark">Menunggu</span>
                  @endif
                </td>
                <td>{{ $krs->tanggal_pengajuan }}</td>
                <td>
                  @if($krs->status == 'menunggu')
                      <form action="{{ route('dosen.setujui', $krs->id_krs) }}" method="POST" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-success btn-action btn-sm mb-1">Setujui</button>
                      </form>
                      <form action="{{ route('dosen.tolak', $krs->id_krs) }}" method="POST" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-warning btn-action btn-sm mb-1">Tolak</button>
                      </form>
                  @else
                      <em>-</em>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
      <!-- Tombol Kembali -->
    <a href="{{ route('dosen.dashboard') }}" class="btn btn-secondary btn-action mb-4" data-aos="fade-right" data-aos-duration="600">
      <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
    </div>
  </main>

  <!-- Bootstrap & AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ once: true });
  </script>
</body>
</html>
