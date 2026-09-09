<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nama_siswa',
        'nis',
        'kelas_id',
        'jenis_kelamin',
        'alamat',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'siswa_id');
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}