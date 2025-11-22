<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Subbab extends Model
{
    use HasFactory;

    protected $table = "subbabs";

    protected $primaryKey = "idsubbab";

    public $incrementing = true;

    protected $fillable = [
        "namasubbab"
    ];

    public function courses()
    {
        return $this->hasMany(Course::class, 'idsubbab', 'idsubbab');
    }
}
