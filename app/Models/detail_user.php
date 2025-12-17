<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class detail_user extends Model
{
    protected $table = 'tb_detail_user';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public $timestamps = false;

    public function kontrak()
    {
        return $this->belongsTo(jenis_kontrak::class, 'id_kontrak');
    }
    public function area()
    {
        return $this->belongsTo(area::class, 'id_area');
    }
    public function jadwal()
    {
        return $this->belongsTo(jadwal::class, 'id_jadwal');
    }
}
