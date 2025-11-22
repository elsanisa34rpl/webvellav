<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumlikeModel extends Model
{
    use HasFactory;

    protected $table = "forumlike";
    protected $primaryKey = "idforumlike";
    public $timestamps = true;

    protected $fillable = [
        'idforumlike',
        'idforum',
        'iduser',
        'created_at',
        'updated_at',
    ];

    public function forum()
    {
        return $this->belongsTo(ForumModel::class, 'idforum', 'idforum');
    }
}
