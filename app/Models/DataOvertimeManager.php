<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataOvertimeManager extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $keyType = "string";
    protected $table = "data_overtime";
    protected $fillable = [
        'name',
        'badge',
        'departemen',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'jenis_overtime',
        'jumlah_jam',
        'model',
        'deskripsi_overtime',
    ];
    public $timestamps = false;
}
