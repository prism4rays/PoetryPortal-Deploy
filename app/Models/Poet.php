<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Poet extends Model implements HasMedia

{
    use HasFactory, InteractsWithMedia;



    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name_urdu',
        'name_english',
		'takhallus',
        'slug',
        'bio_urdu',
        'bio_english',
        'birth_year',
        'death_year',
        'city',
        'country',
        'is_featured',
        'is_published',
        'meta_title',
        'meta_description',
        'views',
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

    public function books()
    {
        return $this->hasMany(PoetBook::class);
    }




    public function poetries()
    {
        return $this->hasMany(Poetry::class);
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
		 * Poet Profile Image
		 */
		$this->addMediaCollection('profile_image')
			->singleFile();

		/**
		 * Gallery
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