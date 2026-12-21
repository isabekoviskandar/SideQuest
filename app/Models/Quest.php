<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quest extends Model
{
    protected $fillable = [
        'category_id',
        'owner_id',
        'title',
        'slug',
        'max_people',
        'address',
        'location',
        'cover_image',
        'date',
        'starts_at',
        'ends_at',
        'website',
        'phone',
        'additional_phone',
        'info',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
