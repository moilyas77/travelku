<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Pesanan extends Model
{
    use SoftDeletes;
    protected $fillable = ['id_user', 'id_paket', 'tanggal_berangkat', 'jumlah_jamaah', 'total_harga', 'status'];
    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
