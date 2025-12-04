<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FakultasModel extends Model
{
    use HasFactory;
    protected $table = 'tb_fakultas';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama_fakultas'
    ];

    public function prodi()
    {
        return $this->hasMany(prodiModel::class, foreignKey: 'fakultas_id');
    }
}
