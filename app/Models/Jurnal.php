<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurnal extends Model
{
    use HasFactory;

    protected $table = 'jurnal';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'mapel_id',
        'tanggal',
        'pertemuan',
        'materi',
        'kegiatan',
        'kehadiran',
        'keterangan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function user()
    {return $this->belongsTo(User::class);}
    public function kelas()
    {return $this->belongsTo(Kelas::class);}
    public function mapel()
    {return $this->belongsTo(Mapel::class);}
}