<?php

namespace App\Models;

use Illuminate\Contracts\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;



class Book extends Model
{
    use HasFactory;
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function scopeWithReviewsCount(Builder $query, $from = null, $to = null): Builder
    {
        return $query
            ->withCount([
                'reviews' => fn(Builder $q) => $this->dateRangeFilter($q, $from, $to),
            ]);
    }
    public function scopeWithAvgRating(Builder $query, $from = null, $to = null): Builder
    {
        return $query
            ->withAvg(
                [
                    'reviews' => fn(Builder $q) => $this->dateRangeFilter($q, $from, $to),
                ],
                'rating',
            );
    }
    public function scopeTitle(Builder $query, string $title): Builder
    {
        return $query->where('title', 'Like', '%' . $title . '%');
    }
    public function scopeDateAfter(Builder $query, string $date): Builder
    {
        return $query->where('created_at', '>', $date);
    }
    public function scopeHighestRated(Builder $query, $from = null, $to = null): Builder
    {
        return $query->withAvgRating()->orderByDesc('reviews_avg_rating');
    }
    public function scopePopular(Builder $query, $from = null, $to = null): Builder
    {
        return $query
            ->withReviewsCount()->orderByDesc('reviews_count');
    }
    public function scopeRecentReviewed(Builder $query): Builder
    {
        return $query
            ->whereRelation('reviews', 'created_at', '>=', now()->modify('-2 years'))
            ->withCount('reviews')
            ->orderByDesc('reviews_count')
            ->limit(5);
    }

    public function scopeMinReviews(Builder $query, int $minReviews): Builder
    {
        return $query->having('reviews_count', '>=', $minReviews);
    }

    private function dateRangeFilter(Builder $query, $start, $end)
    {
        if ($start && !$end) {
            $query->where('created_at', '>=', $start);
        } elseif (!$start && $end) {
            $query->where('created_at', '<=', $end);
        } elseif ($start && $end) {
            $query->whereBetween('created_at', [$start, $end]);
        }
    }
    public function scopePopularLastMonth(Builder $query): Builder
    {
        return $query
            ->popular(now()->subMonth(), now())
            ->highestRated(now()->subMonth(), now())
            ->minReviews(2);
    }
    public function scopePopularLast6Months(Builder $query): Builder
    {
        return $query
            ->popular(now()->subMonths(6), now())
            ->highestRated(now()->subMonths(6), now())
            ->minReviews(5);
    }
    public function scopeHighestRatedLastMonth(Builder $query): Builder
    {
        return $query
            ->highestRated(now()->subMonth(), now())
            ->popular(now()->subMonth(), now())
            ->minReviews(2);
    }
    public function scopeHighestRatedLast6Months(Builder $query): Builder
    {
        return $query
            ->highestRated(now()->subMonths(6), now())
            ->popular(now()->subMonths(6), now())
            ->minReviews(6);
    }
    protected static function booted()
    {
        static::updated(
            fn(Book $book) => cache()->forget('book:' . $book->id)
        );
        static::deleted(
            fn(Book $book) => cache()->forget('book:' . $book->id)
        );
    }

}
