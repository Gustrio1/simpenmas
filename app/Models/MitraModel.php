<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraModel extends Model
{
    use HasFactory;
    protected $table = 'tb_mitra';
    protected $fillable = [
        'mitra',
        'nama_mitra',
        'kepakaran',
    ];
}
