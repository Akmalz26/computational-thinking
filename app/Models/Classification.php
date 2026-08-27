<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Classification extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'ct_score_id',
        'kategori',
        'probabilities',
        'confidence',
        'classified_by',
        'classified_at',
    ];

    protected $casts = [
        'probabilities' => 'array',
        'confidence' => 'double',
        'classified_at' => 'datetime',
    ];

    /**
     * Get the student.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the CT score that was classified.
     */
    public function ctScore(): BelongsTo
    {
        return $this->belongsTo(CtScore::class);
    }

    /**
     * Get the teacher who ran the classification.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'classified_by');
    }

    /**
     * Get the recommendations generated for this classification.
     */
    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    /**
     * Get the strategies direct connection.
     */
    public function strategies(): BelongsToMany
    {
        return $this->belongsToMany(Strategy::class, 'recommendations');
    }
}
