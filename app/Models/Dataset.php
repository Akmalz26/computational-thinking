<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_siswa',
        'decomposition',
        'pattern_recognition',
        'abstraction',
        'algorithmic_thinking',
        'label_ct',
        'source',
    ];
}
