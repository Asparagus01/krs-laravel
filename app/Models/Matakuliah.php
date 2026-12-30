<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'matakuliah';
    protected $primaryKey = 'kode_mk';
    public $incrementing = false;
    public $keyType = 'string';

    protected $fillable = [
        'kode_mk', 'nama_mk', 'sks'
    ];

    // Relasi ke KRS
    public function krs()
    {
        return $this->hasMany(Krs::class, 'kode_mk', 'kode_mk');
    }
}
