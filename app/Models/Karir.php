<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karir extends Model
{
    protected $table = 'tb_iklan_karir';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function area()
    {
        return $this->belongsTo(area::class, 'id_area');
    }
    public function jenis()
    {
        return $this->belongsTo(jenis_kontrak::class, 'id_jenis_kerja');
    }
}
