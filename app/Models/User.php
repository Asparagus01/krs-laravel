<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';           // nama tabel sesuai migration
    protected $primaryKey = 'id_user';   // primary key sesuai migration

    protected $fillable = [
        'username', 'password', 'nama_lengkap', 'email', 'role'
    ];

    protected $hidden = [
        'password',
    ];

    public $timestamps = true;

    public function krs()
{
    return $this->hasMany(Krs::class, 'id_user', 'id_user');
}

}
