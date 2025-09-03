<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jamaah extends Model
{
    use SoftDeletes;
    protected $fillable = ['id_pesanan', 'nama_lengkap', 'no_ktp', 'no_hp', 'alamat', 'dokumen'];
    protected $dates = ['deleted_at'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }
}
