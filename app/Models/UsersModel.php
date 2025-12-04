<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UsersModel extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'tb_users';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'password', 'status', 'role'];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    public function dosen()
    {
        return $this->belongsTo(DosenModel::class, 'user_id');
    }
}
