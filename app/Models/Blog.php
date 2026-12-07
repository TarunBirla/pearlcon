<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image',
        'status',
        'publish_date',
        'author_name',
    ];

    protected $casts = [
        'publish_date' => 'date',
    ];

    /**
     * Scope to only active and published blog posts.
     */
    public function scopePublished(Builder $query): Builder
    {
        $cutoffDate = Carbon::now()->addHours(12)->toDateString();

        return $query->where('status', 'active')
            ->where(function (Builder $q) use ($cutoffDate) {
                $q->whereNull('publish_date')
                  ->orWhereDate('publish_date', '<=', $cutoffDate);
            });
    }
}
