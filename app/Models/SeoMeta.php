<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'meta_title',
        'meta_description',
        'keywords',

        'og_title',
        'og_description',
        'og_image',

        'twitter_title',
        'twitter_description',
        'twitter_image',

        'structured_data',

        'canonical_url',

        'robots',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'structured_data' => 'array',
        ];
    }

    /**
     * Relationships
     */

    public function seoable()
    {
        return $this->morphTo();
    }
}