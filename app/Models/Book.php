<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(\App\Models\Loan::class, 'book_id');
    }

    public function getStokTersediaAttribute()
    {
        return $this->stok - $this->peminjaman()
            ->where('status', 'approved')
            ->sum('jumlah');
    }
}
