<?php

namespace App\Models;

use Database\Factories\ConferenceFactory;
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

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'users_conferences', 'conference_id', 'user_id');
    }
}
