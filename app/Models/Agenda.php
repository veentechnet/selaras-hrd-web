<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'tb_agenda';
    protected $guarded = [];
    protected $casts = [
        'created_at'  => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function pelamar()
    {
        return $this->belongsTo(DaftarPelamar::class, 'id_user_interview');
    }

    public function area()
    {
        return $this->belongsTo(area::class, 'id_area');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user_pembuat');
    }
}
