<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CtScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'decomposition',
        'pattern_recognition',
        'abstraction',
        'algorithmic_thinking',
        'classified_by',
    ];

    /**
     * Get the student that owns these scores.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the teacher (user) who inputted/classified this score.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'classified_by');
    }

    /**
     * Get the classification result for this score.
     */
    public function classification(): HasOne
    {
        return $this->hasOne(Classification::class);
    }

    /**
     * Helper to compute average CT score.
     */
    public function getAverageScoreAttribute(): float
    {
        return ($this->decomposition + $this->pattern_recognition + $this->abstraction + $this->algorithmic_thinking) / 4.0;
    }
}
