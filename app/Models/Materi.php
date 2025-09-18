<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $primaryKey = 'materi_id';

    protected $fillable = [
        'judul',
        'deskripsi',
        'file_url',
        'tipe_materi',
    ];
}