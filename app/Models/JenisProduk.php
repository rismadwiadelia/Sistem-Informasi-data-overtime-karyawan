<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisProduk extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = "jenis_produk";
    protected $fillable = [
        'id_jenis',
        'jenis_nama',
    ];
    public $timestamps = false;

}
