<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pinjaman extends Model
{
    protected $table = 'tb_pinjaman';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
        'tanggal' => 'datetime:Y-m-d H:i:s',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    public function supervisor1()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function supervisor2()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab');
    }

    public function supervisor3()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab');
    }

    public function bayarpinjaman()
    {
        return $this->hasMany(bayar_pinjaman::class, 'id_pinjaman');
    }
}
