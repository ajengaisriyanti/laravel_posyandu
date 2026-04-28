<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// class Balita extends Model
// {
//     use HasApiTokens, HasFactory, Notifiable;

//     /**
//      * The attributes that are mass assignable.
//      *
//      * @var array<int, string>
//      */
//     protected $fillable = [
//         'nama_anak',
//         'jenis_kelamin',
//         // 'nama_orangtua',
//         'tgl_lahir',
//         'user_id'
//     ];

//     // RELASI KE USER
//     public function user()
//     {
//         return $this->belongsTo(User::class);
//     }
// }

class Balita extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_anak',
        'jenis_kelamin',
        'tgl_lahir',
        'user_id'
    ];

    // RELASI KE USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
