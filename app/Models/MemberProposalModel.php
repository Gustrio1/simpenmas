<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberProposalModel extends Model
{
    use HasFactory;
    protected $table = 'tb_member_proposal';
    protected $primaryKey = 'id';
    protected $fillable = [
        'penelitian_id',
        'dosen_id',
        'peran',
        'tugas'
    ];

    public function penelitian()
    {
        return $this->belongsTo(PengajuanModel::class, 'penelitian_id');
    }

    public function dosen()
    {
        return $this->belongsTo(DosenModel::class, 'dosen_id');
    }
}
