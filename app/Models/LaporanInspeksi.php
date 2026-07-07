<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanInspeksi extends Model
{
    use HasFactory;
    protected $table = 'laporan_inspeksi';
    protected $fillable = ['inspeksi_id','daerah_id','foto','deskripsi'];

    public function inspeksi()
    {
        return $this->BelongsTo(Inspeksi::class);
    }
    public function daerah()
    {
        return $this->BelongsTo(Daerah::class);
    }
}
