<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerilakuRisiko extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'risiko_id';

    protected $fillable = [
        'santri_id',
        'tanggal',
        'jenis_risiko',
        'keterangan',
        'skor_risiko',
    ];
}