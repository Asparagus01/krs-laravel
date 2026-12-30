<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    use HasFactory;

    protected $table = 'krs';
    protected $primaryKey = 'id_krs';

    protected $fillable = [
        'username',
        'kode_mk',
        'sks',
        'status',
        'tanggal_pengajuan',
    ];

    // Relasi ke mahasiswa via username
    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    // Relasi ke matakuliah via kode_mk
    public function matkul()
    {
        return $this->belongsTo(Matakuliah::class, 'kode_mk', 'kode_mk');
    }
    public function user() { return $this->belongsTo(User::class, 'username', 'username'); }
    
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'kode_mk', 'kode_mk');
    }
}
