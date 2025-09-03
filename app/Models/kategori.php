<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class kategori extends Model
{
    use SoftDeletes;
    protected $fillable = ['judul', 'deskripsi'];
    protected $dates = ['deleted_at'];
}
