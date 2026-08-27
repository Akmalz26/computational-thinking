<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelEvaluation extends Model
{
    use HasFactory;

    protected $table = 'model_evaluations';

    protected $fillable = [
        'accuracy',
        'precision_score',
        'recall',
        'f1_score',
        'auc_score',
        'confusion_matrix',
        'classification_report',
        'roc_curve',
        'dataset_size',
        'training_size',
        'testing_size',
        'model_path',
        'trained_by',
        'trained_at',
    ];

    protected $casts = [
        'accuracy' => 'double',
        'precision_score' => 'double',
        'recall' => 'double',
        'f1_score' => 'double',
        'auc_score' => 'double',
        'confusion_matrix' => 'array',
        'classification_report' => 'array',
        'roc_curve' => 'array',
        'trained_at' => 'datetime',
    ];

    /**
     * Get the user who trained this model.
     */
    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trained_by');
    }
}
