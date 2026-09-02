<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mapel extends Model
{
    use HasFactory;
    protected $table = 'mapel';
    protected $fillable = ['nama_mapel', 'kode_mapel'];

    public function jurnal(): HasMany
    {
        return $this->hasMany(Jurnal::class);
    }
}