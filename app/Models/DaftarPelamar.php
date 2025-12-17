<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarPelamar extends Model
{
    protected $table = 'tb_daftar_pelamar';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function karir()
    {
        return $this->belongsTo(Karir::class, 'id_iklan');
    }

    public function family()
    {
        return $this->hasMany(HubunganKeluarga::class, 'id_pelamar');
    }

    public function language()
    {
        return $this->hasMany(Bahasa::class, 'id_pelamar');
    }

    public function training()
    {
        return $this->hasMany(Pelatihan::class, 'id_pelamar');
    }

    public function education()
    {
        return $this->hasMany(Pendidikan::class, 'id_pelamar');
    }

    public function experience()
    {
        return $this->hasMany(RiwayatKerja::class, 'id_pelamar');
    }

    public function reference()
    {
        return $this->hasMany(Refrensi::class, 'id_pelamar');
    }

    public function questioner()
    {
        return $this->hasOne(Pertanyaan::class, 'id_pelamar');
    }
}
