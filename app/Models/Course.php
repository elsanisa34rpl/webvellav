<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['iduser', 'judul', 'deskripsi', 'thumbnail', 'idsubbab', 'document', 'status'];


    public function subbab()
    {
        return $this->belongsTo(Subbab::class, 'idsubbab', 'idsubbab');
    }
}
