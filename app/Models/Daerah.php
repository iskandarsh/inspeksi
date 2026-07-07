<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daerah extends Model
{
    use HasFactory;
    protected $table = 'daerah';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $fillable = [
        'kategori_id',
        'nama_daerah',
    ];
    
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
