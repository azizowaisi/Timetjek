<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeEntry extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'clock_in',
        'clock_out',
        'gps_lat',
        'gps_lng',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'clock_in' => 'datetime',
            'clock_out' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to entries that are not yet clocked out.
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNull('clock_out');
    }

    /**
     * Scope to entries belonging to the given user.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function isOpen(): bool
    {
        return $this->clock_out === null;
    }
}
