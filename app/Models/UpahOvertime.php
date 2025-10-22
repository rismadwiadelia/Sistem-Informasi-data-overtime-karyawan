<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpahOvertime extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $keyType = "string";
    protected $table = "upah_overtime";
    protected $fillable = [
        'badge',
        'name',
        'tanggal',
        'jabatan',
        'departemen',
        'jumlah_overtime',
        'jenis_overtime',
        'upah_overtime',
    ];
    public $timestamps = false;
}
