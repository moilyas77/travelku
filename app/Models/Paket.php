<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paket extends Model
{
    use SoftDeletes;
    protected $fillable = ['id_kategori', 'nama_paket', 'deskripsi', 'harga', 'img'];
    protected $dates = ['deleted_at']; 

    public function kategori()
    {
        return $this->belongsTo(kategori::class, 'id_kategori');
    }
}
