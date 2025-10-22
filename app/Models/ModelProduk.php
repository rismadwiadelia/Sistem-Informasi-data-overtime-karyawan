<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelProduk extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = "model_produk";
    protected $fillable = [
        'id_model',
        'nama_model',
    ];
    public $timestamps = false;

}
