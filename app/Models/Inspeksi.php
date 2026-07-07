<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspeksi extends Model
{
    use HasFactory;
    protected $table = 'inspeksi';
    protected $fillable = ['user_id','kategori_id','tanggal'];
    public $timestamps = true;
    public function user()
    {
        return $this->BelongsTo(User::class);
    }
    public function kategori()
    {
        return $this->BelongsTo(Kategori::class);
    }
    public function laporan_inspeksi()
    {
        return $this->HasMany(LaporanInspeksi::class);
    }
    
}
