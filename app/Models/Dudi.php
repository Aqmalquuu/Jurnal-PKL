<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dudi extends Model
{
    //
    protected $fillable = [
        'nama_dudi',
        'bidang_usaha',
        'alamat',
        'nama_direktur',
        'nama_pembimbing',
        'kontak'
    ];

    public function siswa() {
        return $this->hasMany(Siswa::class, 'id_dudi');
    }
}
