<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumModel extends Model
{
    use HasFactory;

    protected $table = "forum";
    protected $primaryKey = "idforum";
    public $timestamps = true;

    protected $fillable = [
        'idforum',
        'iduser',
        'judul',
        'deskripsi',
        'foto',
        'created_at',
        'updated_at',
    ];

    public function like()
    {
        return $this->hasMany(ForumlikeModel::class, 'idforum', 'idforum');
    }

    public function comment()
    {
        return $this->hasMany(ForumcommentModel::class, 'idforum', 'idforum');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'id');
    }
}
