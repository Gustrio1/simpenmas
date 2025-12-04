<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;

class biayakelModel extends Model
{
    use HasFactory;
    protected $table = 'tb_biaya_kel';
    protected $primaryKey = 'id';
    protected $fillable = ['nama_biaya', 'status'];

    public function komponen(): HasMany
    {
        return $this->hasMany(biayakomModel::class, 'kelompok_id');
    }
}
