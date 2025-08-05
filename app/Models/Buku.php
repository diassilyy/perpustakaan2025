<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'kategori',
        'penerbit',
        'pengarang',
        'tahun_terbit',
        'isbn',
        'i_buku_baik',
        'i_buku_rusak',
    ];
}
