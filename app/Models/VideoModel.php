<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoModel extends Model
{
    use HasFactory;

    protected $table = "video";
    protected $primaryKey = "idvideo";
    public $timestamps = true;

    protected $fillable = [
        'idvideo',
        'judul',
        'deskripsi',
        'video',
        'created_at',
        'updated_at',
    ];
}
