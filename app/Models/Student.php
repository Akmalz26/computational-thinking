<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jurusan',
        'user_id',
    ];

    /**
     * Get the teacher (user) that created/manages this student.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the CT scores for this student.
     */
    public function scores(): HasMany
    {
        return $this->hasMany(CtScore::class);
    }

    /**
     * Get the latest CT score for this student.
     */
    public function latestScore(): HasOne
    {
        return $this->hasOne(CtScore::class)->latestOfMany();
    }

    /**
     * Get the classifications for this student.
     */
    public function classifications(): HasMany
    {
        return $this->hasMany(Classification::class);
    }

    /**
     * Get the latest classification for this student.
     */
    public function latestClassification(): HasOne
    {
        return $this->hasOne(Classification::class)->latestOfMany();
    }
}
