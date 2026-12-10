<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\Searchable;



class Article extends Model implements HasMedia

{
    use HasFactory,
    InteractsWithMedia,
    Searchable;



    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'user_id',
        'poet_id',

        'title_urdu',
        'title_english',

        'slug',

        'content_urdu',
        'content_english',

        'excerpt',

        'featured_image',

        'type',

        'status',

        'is_featured',
        'is_published',

        'views',

        'published_at',

        'meta_title',
        'meta_description',

        'search_index',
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

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function poet()
    {
        return $this->belongsTo(Poet::class);
    }

    public function tags()
    {
        return $this->morphToMany(
            PoetryTag::class,
            'taggable'
        );
    }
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
		 * Featured Image
		 */
		$this->addMediaCollection('featured_image')
			->singleFile();

		/**
		 * Article Gallery
		 */
		$this->addMediaCollection('gallery');

		/**
		 * Attachments
		 */
		$this->addMediaCollection('attachments');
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