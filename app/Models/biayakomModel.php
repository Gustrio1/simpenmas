<?php

namespace App\Models;

use \App\Models\biayakelModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class biayakomModel extends Model
{
    use HasFactory;
    protected $table = 'tb_biaya_kom';
    protected $primaryKey = 'id';
    protected $fillable = ['kelompok_id', 'nama_komponen', 'status'];

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(biayakelModel::class, 'kelompok_id');
    }
}
