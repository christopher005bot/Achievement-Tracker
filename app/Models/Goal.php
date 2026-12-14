<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Goal extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'title',
        'description',
        'category',
        'progress',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'deadline' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Goal $goal): void {
            $goal->status = (int) $goal->progress >= 100
                ? self::STATUS_COMPLETED
                : self::STATUS_ACTIVE;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
