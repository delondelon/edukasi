<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizSoal extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'soal_id';

    protected $fillable = [
        'quiz_id',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'jawaban_ben',
    ];
}