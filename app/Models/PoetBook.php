<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Str;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PoetBook extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [

        'poet_id',

        'title_urdu',
        'title_english',

        'slug',

        'description_urdu',
        'description_english',

        'year',
		'default_layout_type',
		'cover_image',

        'is_featured',
        'is_published',

        'meta_title',
        'meta_description',

        'views',
    ];

	protected $casts = [
		'is_featured' => 'boolean',
		'is_published' => 'boolean',
		'default_layout_type' => \App\Enums\PoetryLayoutType::class,
	];

    /*
    |--------------------------------------------------------------------------
    | AUTO SLUG
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($book) {

            if (empty($book->slug)) {

                $book->slug = Str::slug($book->title_english);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function poet()
    {
        return $this->belongsTo(Poet::class);
    }

    /*
    |--------------------------------------------------------------------------
    | MEDIA COLLECTIONS
    |--------------------------------------------------------------------------
    */

    public function registerMediaCollections(): void
    {
        /*
        |--------------------------------------------------------------------------
        | BOOK COVER
        |--------------------------------------------------------------------------
        */

        $this
            ->addMediaCollection('cover')
            ->singleFile();

        /*
        |--------------------------------------------------------------------------
        | PDF BOOK
        |--------------------------------------------------------------------------
        */

        $this
            ->addMediaCollection('pdf')
            ->singleFile();
    }

    /*
    |--------------------------------------------------------------------------
    | MEDIA CONVERSIONS
    |--------------------------------------------------------------------------
    */

    public function registerMediaConversions(
        ?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null
    ): void {

        /*
        |--------------------------------------------------------------------------
        | THUMB
        |--------------------------------------------------------------------------
        */

        $this
            ->addMediaConversion('thumb')
            ->width(300)
            ->height(450)
            ->sharpen(10);

        /*
        |--------------------------------------------------------------------------
        | PREVIEW
        |--------------------------------------------------------------------------
        */

        $this
            ->addMediaConversion('preview')
            ->width(600)
            ->height(900);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getCoverUrlAttribute()
    {
        return $this->getFirstMediaUrl('cover');
    }

    public function getCoverThumbAttribute()
    {
        return $this->getFirstMediaUrl('cover', 'thumb');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }


	public function poetries()
		{
			return $this->hasMany(Poetry::class);
		}

}