<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demosi extends Model
{
    protected $table = 'tb_mutasi';
    protected $guarded = [];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user_mutasi');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'id_pembuat');
    }

    public function area()
    {
        return $this->belongsTo(area::class, 'id_cabang');
    }
}
