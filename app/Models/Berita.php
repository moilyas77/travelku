<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use SoftDeletes;

    protected $fillable = ['judul', 'isi', 'img'];
    protected $dates = ['deleted_at'];
}
