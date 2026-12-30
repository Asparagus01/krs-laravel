<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS {{ $user->nama_lengkap }}</title>
    <style>
        /* =========================
           Body & Typography
           ========================= */
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            color: #333;
            margin: 20px;
        }
        h3 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 10px;
        }
        p { margin: 2px 0; }

        /* =========================
           Table Styles
           ========================= */
        table {
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000; 
            padding: 6px; 
            text-align: center;
        }
        th {
            background: #1976d2; 
            color: #fff; 
            font-weight: bold;
        }

        /* =========================
           Badge Status
           ========================= */
        .badge-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            color: #fff;
            font-size: 11px;
        }
        .badge-status.menunggu { background: #ffc107; }
        .badge-status.disetujui { background: #28a745; }
        .badge-status.ditolak { background: #dc3545; }

        /* =========================
           Total SKS
           ========================= */
        .total-sks {
            margin-top: 15px;
            font-weight: bold;
            text-align: right;
        }
    </style>
</head>
<body>
    <!-- Header KRS -->
    <h3>Kartu Rencana Studi (KRS)</h3>
    <p><strong>Nama:</strong> {{ $user->nama_lengkap ?? $user->name }}</p>
    <p><strong>Username:</strong> {{ $user->username }}</p>

    <!-- Tabel Mata Kuliah -->
    <table>
        <thead>
            <tr>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Status</th>
                <th>Tanggal Pengajuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krs as $item)
            <tr>
                <td>{{ $item->kode_mk }}</td>
                <td>{{ $item->nama_mk }}</td>
                <td>{{ $item->sks }}</td>
                <td>
                    <span class="badge-status {{ $item->status }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td>{{ $item->tanggal_pengajuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Total SKS -->
    <p class="total-sks">Total SKS: {{ $totalSks }}</p>
</body>
</html>
