<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LuaranModel extends Model
{
    protected $table = 'tb_luaran';
    protected $primaryKey = 'id';
    protected $fillable = ['nama_luaran', 'kategori', 'jenis'];

    public function proposalLuaran()
    {
        return $this->hasMany(ProposalLuaranModel::class, 'proluaran_id');
    }
}
