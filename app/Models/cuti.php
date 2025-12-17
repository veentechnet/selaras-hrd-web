<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cuti extends Model
{
    protected $table = 'tb_cuti';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function replace()
    {
        return $this->belongsTo(User::class, 'id_user_pengganti');
    }
    public function category()
    {
        return $this->belongsTo(CutiKategori::class, 'id_kategori_cuti');
    }
}
