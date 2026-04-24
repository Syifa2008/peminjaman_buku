<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'nama_kategori',
        'deskripsi'
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Accessor untuk field nama
    public function getNamaAttribute()
    {
        return $this->nama_kategori;
    }

    // Mutator untuk field nama
    public function setNamaAttribute($value)
    {
        $this->nama_kategori = $value;
    }
}
