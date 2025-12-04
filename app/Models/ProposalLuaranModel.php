<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalLuaranModel extends Model
{
    use HasFactory;

    protected $table = 'tb_proposal_luaran';
    protected $primaryKey = 'id';
    protected $fillable = [
        'proluaran_id',
        'tahun'
    ];

    public function luaran()
    {
        return $this->belongsTo(LuaranModel::class, 'proluaran_id');
    }
}
