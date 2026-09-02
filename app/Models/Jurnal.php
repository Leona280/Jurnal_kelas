<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jurnal extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'kelas_id', 'mapel_id',
        'tanggal', 'pertemuan', 'materi',
        'kegiatan', 'kehadiran', 'keterangan'
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function kelas(): BelongsTo { return $this->belongsTo(Kelas::class); }
    public function mapel(): BelongsTo { return $this->belongsTo(Mapel::class); }
}