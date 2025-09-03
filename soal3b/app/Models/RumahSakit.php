<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RumahSakit extends Model
{
    use HasFactory;

    // Tentukan nama tabel agar tidak plural otomatis
    protected $table = 'rumah_sakit';

    protected $fillable = [
        'nama_rumah_sakit',
        'alamat',
        'email',
        'telepon',
    ];

    // Relasi ke pasien
    public function pasien()
    {
        return $this->hasMany(Pasien::class);
    }
}
