<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jurnal extends Model
{
    use HasFactory;

    protected $table = 'jurnal';

    protected $fillable = [
        'user_id',
        'siswa_id',
        'kelas_id',
        'mapel_id',
        'tanggal',
        'pertemuan',
        'materi',
        'kegiatan',
        'kehadiran',
        'kehadiran_guru',
        'keterangan',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }

    public function masihBisaDiedit(): bool
    {
        return $this->created_at->gt(now()->subDay());
    }

    public function bisaDiubahOleh(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->siswa_id !== null
            && (int) $this->siswa_id === (int) $user->siswa_id
            && $this->masihBisaDiedit();
    }
}
