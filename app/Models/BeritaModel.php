<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaModel extends Model
{
    use HasFactory;

    protected $table = "berita";
    protected $primaryKey = "idberita";
    public $timestamps = true;

    protected $fillable = [
        'idberita',
        'judul',
        'deskripsi',
        'foto',
        'created_at',
        'updated_at',
    ];
}
