<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{

    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'tb_user';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function jabatan()
    {
        return $this->belongsTo(jabatan::class, 'id_jabatan');
    }

    public function divisi()
    {
        return $this->belongsTo(divisi::class, 'id_divisi');
    }

    public function role_web()
    {
        return $this->belongsTo(role::class, 'role_web');
    }

    public function role_aplikasi()
    {
        return $this->belongsTo(role::class, 'role_aplikasi');
    }

    public function lembur()
    {
        return $this->hasMany(lembur::class, 'id_user');
    }

    public function absensi()
    {
        return $this->hasMany(absensi::class, 'id_user');
    }

    public function detail()
    {
        return $this->hasOne(detail_user::class, 'id_user');
    }

    public function pinjaman()
    {
        return $this->hasMany(pinjaman::class, 'id_user');
    }

    public function gaji()
    {
        return $this->hasMany(gaji::class, 'id_user');
    }

    public function resign()
    {
        return $this->hasOne(resign::class, 'id_user');
    }
}
