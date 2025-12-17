<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    protected $table = 'tb_pertanyaan';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public $timestamps = false;

    public function pelamar()
    {
        return $this->belongsTo(DaftarPelamar::class, 'id_pelamar');
    }
}
