<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;
    
    // Memberi tahu Laravel bahwa primary key-nya adalah 'santri_id'
    protected $primaryKey = 'santri_id';

    // Memberi tahu Laravel bahwa kolom ID bukan auto-incrementing
    public $incrementing = false;

    // Menentukan tipe data primary key sebagai 'integer'
    protected $keyType = 'integer';

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'prodi_pesantr',
    ];
}