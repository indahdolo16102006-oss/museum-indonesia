<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilMuseum extends Model
{
    protected $table = 'profil_museums';

    protected $fillable = [
        'nama_museum',
        'sejarah',
        'deskripsi',
        'visi',
        'misi',
        'alamat',
        'email',
        'telepon',
        'foto',
    ];
}