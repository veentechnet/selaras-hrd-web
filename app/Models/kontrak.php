<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kontrak extends Model
{
    protected $table = 'tb_pembaruan_kontrak';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function penerima()
    {
        return $this->belongsTo(User::class, 'id_penerima');
    }
    public function pengirim()
    {
        return $this->belongsTo(User::class, 'id_pengirim');
    }

    public function jenis_kontrak(){
        return $this->belongsTo(jenis_kontrak::class, 'id_kontrak');
    }

    public function userDetail(){
        return $this->belongsTo(detail_user::class, 'id_user');
    }

    public function area(){
        return $this->belongsTo(area::class, 'id_area');
    }
}
