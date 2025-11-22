<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumcommentModel extends Model
{
    use HasFactory;

    protected $table = "forumcomment";
    protected $primaryKey = "idforumcomment";
    public $timestamps = true;

    protected $fillable = [
        'idforumcomment',
        'idforum',
        'iduser',
        'comment',
        'file',
        'created_at',
        'updated_at',
    ];

    public function forum()
    {
        return $this->belongsTo(ForumModel::class, 'idforum', 'idforum');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'id');
    }
}
