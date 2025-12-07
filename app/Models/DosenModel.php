<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DosenModel extends Model
{
    use HasFactory;
    protected $table = 'tb_dosen';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nidn',
        'nik',
        'prodi_id',
        'nama_lengkap',
        'jenis_kelamin',
        'email',
        'no_hp',
        'jabatan_akademik',
        'jenjang_pendidikan',
        'alamat',
        'foto_dosen'
    ];

    public function prodi()
    {
        return $this->belongsTo(ProdiModel::class, 'prodi_id');
    }

    public function user()
    {
        return $this->hasOne(UsersModel::class, 'user_id');
    }

    public function memberProposals()
    {
        return $this->hasMany(MemberProposalModel::class, 'dosen_id');
    }

    public function arsip()
    {
        return $this->hasMany(ArsipModel::class, 'dosen_id');
    }
}
