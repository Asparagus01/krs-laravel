<!-- resources/views/admin/krs/edit.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit KRS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; }
    .navbar-custom { background: linear-gradient(90deg, #0d47a1, #1976d2, #42a5f5); }
    .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: #fff !important; font-weight: 500; }
    .navbar-custom .nav-link:hover { color: #ffeb3b !important; }
    .card-custom { border-radius: 15px; padding: 25px; background: #fff; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
    .btn-back { background: #f44336; color: #fff; border-radius: 10px; font-weight: 600; padding: 10px 20px; }
    .btn-back:hover { background: #d32f2f; transform: translateY(-2px); }
    .btn-submit { background: #1976d2; color: #fff; border-radius: 10px; font-weight: 600; padding: 10px 20px; }
    .btn-submit:hover { background: #0d47a1; transform: translateY(-2px); }
  </style>
</head>
<body>
  <!-- Navbar Admin -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-university me-2"></i>TAU - Admin
        </a>
    </div>
  </nav>

  <!-- Content -->
  <main class="container py-5">
    <div class="card-custom" data-aos="fade-up">
      <h3 class="mb-4"><i class="fas fa-edit me-2"></i>Edit KRS</h3>

      <form action="{{ route('admin.krs.update', $krs->id_krs) }}" method="POST">
    @csrf
    @method('PUT')


        <!-- Mahasiswa -->
        <div class="mb-3">
          <label class="form-label">Mahasiswa</label>
          <select name="username" class="form-select" required>
            <option value="">-- Pilih Mahasiswa --</option>
            @foreach($users as $user)
              <option value="{{ $user->username }}" {{ $user->username == $krs->username ? 'selected' : '' }}>
                {{ $user->nama_lengkap }} ({{ $user->username }})
              </option>
            @endforeach
          </select>
        </div>

        <!-- Mata Kuliah -->
        <div class="mb-3">
          <label class="form-label">Mata Kuliah</label>
          <select name="kode_mk" class="form-select" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach($matkuls as $matkul)
              <option value="{{ $matkul->kode_mk }}" {{ $matkul->kode_mk == $krs->kode_mk ? 'selected' : '' }}>
                {{ $matkul->nama_mk }} ({{ $matkul->kode_mk }})
              </option>
            @endforeach
          </select>
        </div>

        <!-- Status -->
        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select" required>
            <option value="menunggu" {{ $krs->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="disetujui" {{ $krs->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
            <option value="ditolak" {{ $krs->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
          </select>
        </div>

        <button type="submit" class="btn btn-submit"><i class="fas fa-save me-1"></i>Simpan</button>
        <a href="{{ route('admin.krs.index') }}" class="btn btn-back ms-2"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
      </form>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>AOS.init({ once:true });</script>
</body>
</html>
