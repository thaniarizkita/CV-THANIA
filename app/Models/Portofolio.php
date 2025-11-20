<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'portofolio';

    protected $fillable = [
        'biodata_id',
        'judul',
        'deskripsi',
        'gambar',
        'link_url',
        'kategori',
    ];

    public function biodata()
    {
        return $this->belongsTo(Biodata::class);
    }
}