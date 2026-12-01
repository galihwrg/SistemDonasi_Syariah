<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationDistribution extends Model
{
    public const CATEGORIES = [
        'Pendidikan',
        'Yatim Dhuafa',
        'Kemanusiaan & Bencana',
        'Dakwah & Sarana Ibadah',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'description',
        'location',
        'distribution_date',
        'amount_disbursed',
        'image_path',
        'is_published',
    ];

    protected $casts = [
        'distribution_date' => 'date',
        'amount_disbursed' => 'integer',
        'is_published' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
