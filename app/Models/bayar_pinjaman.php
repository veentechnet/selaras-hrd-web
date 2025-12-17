<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bayar_pinjaman extends Model
{
    protected $table = 'tb_pembayaran_pinjaman';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
        'jatuh_tempo' => 'datetime:Y-m-d H:i:s',
    ];

    public function pinjaman()
    {
        return $this->belongsTo(pinjaman::class, 'id_pinjaman');
    }
}
