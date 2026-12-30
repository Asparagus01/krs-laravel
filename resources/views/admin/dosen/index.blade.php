<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Dosen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; }
    .navbar-custom { 
      background: linear-gradient(90deg, #0d47a1, #1976d2, #42a5f5); 
      box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
    }
    .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: #fff !important; font-weight: 500; }
    .navbar-custom .nav-link:hover { color: #ffeb3b !important; }
    .profile-img { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 2px solid #fff; transition: transform 0.3s; }
    .profile-img:hover { transform: scale(1.1); }
    .card-custom { border-radius: 15px; padding: 25px; background: #fff; box-shadow: 0 8px 25px rgba(0,0,0,0.1); transition: transform 0.3s; }
    .card-custom:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .table-custom th { background: #1976d2; color: #fff; text-align: center; vertical-align: middle; }
    .table-custom td { vertical-align: middle; }
    .btn-back { background: #f44336; color: #fff; border-radius: 10px; font-weight: 600; padding: 10px 20px; transition: 0.2s; }
    .btn-back:hover { background: #d32f2f; transform: translateY(-2px); }
    .btn-action { border-radius: 8px; font-weight: 600; padding: 6px 12px; transition: 0.2s; }
    .btn-action:hover { transform: translateY(-2px); }
  </style>
</head>
<body>
  <!-- Navbar Admin -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-university me-2"></i>TAU - Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                        data-bs-toggle="dropdown">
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

  <!-- Content -->
  <main class="container py-5">
    <div class="card-custom" data-aos="fade-up">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="fas fa-user-tie me-2"></i>Data Dosen</h3>
        <!-- Perbaikan route -->
        <a href="{{ route('admin.dosen.create') }}" class="btn btn-success btn-action">
            <i class="fas fa-plus me-1"></i>Tambah Dosen
        </a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover table-custom align-middle">
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Nama Lengkap</th>
              <th>Email</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($dosen as $index => $item)
            <tr data-aos="fade-up" data-aos-delay="{{ $index*50 }}">
              <td>{{ $index+1 }}</td>
              <td>{{ $item->username }}</td>
              <td>{{ $item->nama_lengkap }}</td>
              <td>{{ $item->email }}</td>
              <td class="text-center">
                <a href="{{ route('admin.dosen.edit',$item->id_user) }}" class="btn btn-warning btn-sm btn-action">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.dosen.destroy',$item->id_user) }}" method="POST" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Hapus dosen ini?')">
                    <i class="fas fa-trash"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <a href="{{ route('admin.dashboard') }}" class="btn btn-back mt-3">
        <i class="fas fa-arrow-left me-1"></i>Kembali
      </a>
    </div>
  </main>

  <!-- Footer -->
  @include('layouts.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ once:true });
  </script>
</body>
</html>
