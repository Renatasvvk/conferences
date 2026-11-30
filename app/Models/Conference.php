<?php

namespace App\Models;

use Database\Factories\ConferenceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Conference extends Model
{
    /** @use HasFactory<ConferenceFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'lecturers',
        'date',
        'time',
        'address',
    ];

    public function scopeUpcoming(Builder $query): Builder
    {
        $now = now();

        return $query->where(function (Builder $query) use ($now) {
            $query->where('date', '>', $now->toDateString())
                ->orWhere(function (Builder $query) use ($now) {
                    $query->where('date', $now->toDateString())
                        ->where('time', '>=', $now->format('H:i'));
                });
        });
    }

    public function isPast(): bool
    {
        return $this->date.' '.$this->time < now()->format('Y-m-d H:i');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'users_conferences', 'conference_id', 'user_id');
    }
}
