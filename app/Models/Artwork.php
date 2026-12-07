<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artwork extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'narration',
        'quran_reference',
        'quran_arabic',
        'quran_translation',
        'image_path',
        'dimensions',
        'status',
        'rejection_reason',
        'download_count',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'download_count' => 'integer',
        ];
    }

    /**
     * Contributor who uploaded the artwork.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Category of the artwork.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Donations received for this artwork.
     *
     * @return HasMany<Donation, $this>
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * Users who saved this artwork.
     *
     * @return BelongsToMany<User, $this>
     */
    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_collections', 'artwork_id', 'user_id')
            ->withTimestamps();
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ArtworkLike::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ArtworkComment::class)->latest();
    }

    public function isLikedBy(?int $userId, ?string $sessionId): bool
    {
        if ($userId) {
            return $this->likes()->where('user_id', $userId)->exists();
        }

        if ($sessionId) {
            return $this->likes()->whereNull('user_id')->where('session_id', $sessionId)->exists();
        }

        return false;
    }

    /**
     * Scope a query to only include approved artworks.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
