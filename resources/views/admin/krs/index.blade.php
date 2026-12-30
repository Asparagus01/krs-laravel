<!-- resources/views/admin/data_krs.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data KRS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; }
    .navbar-custom { background: linear-gradient(90deg, #0d47a1, #1976d2, #42a5f5); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: #fff !important; font-weight: 500; }
    .navbar-custom .nav-link:hover { color: #ffeb3b !important; }
    .card-custom { border-radius: 15px; padding: 25px; background: #fff; box-shadow: 0 8px 25px rgba(0,0,0,0.1); transition: transform 0.3s; }
    .card-custom:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .table-custom th { background: #1976d2; color: #fff; text-align: center; vertical-align: middle; }
    .table-custom td { vertical-align: middle; text-align: center; }
    .badge-status { padding: 6px 12px; border-radius: 10px; color:#fff; font-weight:500; }
    .badge-status.menunggu { background: #ffc107; }
    .badge-status.disetujui { background: #28a745; }
    .badge-status.ditolak { background: #dc3545; }
    .btn-back { background: #f44336; color: #fff; border-radius: 10px; font-weight: 600; padding: 10px 20px; transition: 0.2s; }
    .btn-back:hover { background: #d32f2f; transform: translateY(-2px); }
    .btn-edit { background: #ff9800; color: #fff; border-radius: 8px; transition: 0.2s; padding: 5px 10px; }
    .btn-edit:hover { background: #f57c00; }
    .btn-delete { background: #f44336; color: #fff; border-radius: 8px; transition: 0.2s; padding: 5px 10px; }
    .btn-delete:hover { background: #d32f2f; }
    .btn-add { background: #1976d2; color: #fff; border-radius: 10px; font-weight: 600; padding: 8px 20px; transition: 0.2s; }
    .btn-add:hover { background: #0d47a1; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin
      </a>
    </div>
  </nav>

  <div class="container my-5">
    <div class="card-custom">
      <h3 class="mb-4">Data KRS Mahasiswa</h3>

      <div class="table-responsive">
    <table class="table table-bordered table-custom">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krs as $index => $item)
            <tr data-aos="fade-up" data-aos-delay="{{ $index*50 }}">
                <td>{{ $index+1 }}</td>
                <td>{{ $item->mahasiswa->nama_lengkap ?? '-' }}</td>
                <td>{{ $item->matkul->kode_mk ?? '-' }}</td>
                <td>{{ $item->matkul->nama_mk ?? '-' }}</td>
                <td>{{ $item->matkul->sks ?? '-' }}</td>
                <td>
                    @php
                        $statusClass = match($item->status) {
                            'menunggu' => 'menunggu',
                            'disetujui' => 'disetujui',
                            'ditolak' => 'ditolak',
                            default => 'menunggu',
                        };
                    @endphp
                    <span class="badge-status {{ $statusClass }}">{{ $item->status ?? '-' }}</span>
                </td>
                <td>
                    <!-- Tombol Edit -->
                    <a href="{{ route('admin.krs.edit', $item->id_krs) }}" class="btn btn-sm btn-primary me-1">
                        <i class="fas fa-edit"></i>
                    </a>
                    <!-- Tombol Hapus -->
                    <form action="{{ route('admin.krs.destroy', $item->id_krs) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Tidak ada data KRS.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

      <a href="{{ route('admin.dashboard') }}" class="btn btn-back mt-3">
        <i class="fas fa-arrow-left me-1"></i>Kembali
      </a>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ duration: 800, easing: 'slide', once: true });
  </script>
</body>
</html>
