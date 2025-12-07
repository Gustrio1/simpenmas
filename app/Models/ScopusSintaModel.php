<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScopusSintaModel extends Model
{
    use HasFactory;
    protected $table = 'tb_scopus_sinta';
    protected $primaryKey = 'id';
    protected $fillable = [
        'sinta_level',
        'scopus_level'
    ];

    public function arsip()
    {
        return $this->hasMany(ArsipModel::class, 'arsip_id');
    }
}
