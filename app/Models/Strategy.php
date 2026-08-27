<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Strategy extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori',
        'tipe',
        'nama',
        'deskripsi',
        'urutan',
    ];

    /**
     * Get the recommendations referencing this strategy.
     */
    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    /**
     * Get classifications that recommended this strategy.
     */
    public function classifications(): BelongsToMany
    {
        return $this->belongsToMany(Classification::class, 'recommendations');
    }
}
