<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoetryTag extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'meta_title',
        'meta_description',
        'is_featured',
        'is_published',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Relationships
     */

    public function poetries()
    {
        return $this->morphedByMany(
            Poetry::class,
            'taggable'
        );
    }

	public function articles()
		{
			return $this->morphedByMany(
				Article::class,
				'taggable'
			);
		}

	public function seo()
	{
		return $this->morphOne(
			SeoMeta::class,
			'seoable'
		);
	}
}