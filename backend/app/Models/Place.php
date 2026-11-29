<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Place extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'category',
        'rating',
        'description',
        'address',
        'latitude',
        'longitude',
        'visit_date',
        'is_favorite',
        'favorited_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'is_favorite' => 'boolean',
            'favorited_at' => 'datetime',
            'visit_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}