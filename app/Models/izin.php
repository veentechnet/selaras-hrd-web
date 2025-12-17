<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class izin extends Model
{
    protected $table = 'tb_izin';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function responsible()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab');
    }
    public function category()
    {
        return $this->belongsTo(IzinKategori::class, 'id_kategori_izin');
    }
}
