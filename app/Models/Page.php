<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\Searchable;


class Page extends Model implements HasMedia

{
    use HasFactory,
    InteractsWithMedia,
    Searchable;



    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'title_urdu',
        'title_english',

        'slug',

        'content_urdu',
        'content_english',

        'type',

        'status',

        'is_featured',
        'is_published',

        'meta_title',
        'meta_description',

        'search_index',

        'published_at',

        'views',

        'sort_order',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Relationships
     */

    public function comments()
    {
        return $this->morphMany(
            Comment::class,
            'commentable'
        );
    }

	public function favorites()
	{
		return $this->morphMany(
			Favorite::class,
			'favoritable'
		);
	}

	public function seo()
	{
		return $this->morphOne(
			SeoMeta::class,
			'seoable'
		);
	}

	public function registerMediaCollections(): void
	{
		/**
		 * Banner Image
		 */
		$this->addMediaCollection('banner')
			->singleFile();

		/**
		 * Page Gallery
		 */
		$this->addMediaCollection('gallery');
	}

	public function registerMediaConversions($media = null): void
	{
		$this->addMediaConversion('thumb')
			->width(300)
			->height(300);

		$this->addMediaConversion('medium')
			->width(800)
			->height(800);
	}
}