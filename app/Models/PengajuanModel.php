<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanModel extends Model
{
    use HasFactory;
    protected $table = 'tb_jenis_pengajuan';
    protected $primaryKey = 'id';
    protected  $fillable = ['nama_jenis', 'kategori'];

    public function penelitian()
    {
        return $this->hasMany(PenelitianModel::class, 'pengajuan_id');
    }

    public function memberProposals()
    {
        return $this->hasMany(MemberProposalModel::class, 'pengajuan_id');
    }
}
