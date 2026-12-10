<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Poet;
use App\Models\PoetryVerse;
use App\Models\PoetryCategory;


use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

use App\Enums\VerificationStatus;
use App\Traits\Searchable;
use App\Traits\HasVerificationStatus;



class Poetry extends Model implements HasMedia

{



	use HasFactory,
    InteractsWithMedia,
    Searchable,
    HasVerificationStatus;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
		'poet_id',
		'poet_book_id',
		'poetry_category_id',
		'book_id',
		'book_section_id',

		'title_urdu',
		'title_english',
		'poem_sub_title',
		'slug',

		'content_urdu',
		'content_english',
		'roman_urdu',

		'type',
        'layout_type',

		'radeef',
		'qafia',
		'beher',

		'status',
		'verification_status',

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
            'layout_type' => \App\Enums\PoetryLayoutType::class,
            'is_published' => 'boolean',
            'published_at' => 'datetime',
			'verification_status' => VerificationStatus::class,
        ];
    }

    /**
     * Relationships
     */

    public function poet()
    {
        return $this->belongsTo(Poet::class);
    }

    public function category()
    {
        return $this->belongsTo(
            PoetryCategory::class,
            'poetry_category_id'
        );
    }

	public function book()
			{
					return $this->belongsTo(PoetBook::class, 'poet_book_id');
			}



    public function section()
    {
        return $this->belongsTo(
            BookSection::class,
            'book_section_id'
        );
    }

    public function verses()
    {

		return $this->hasMany(PoetryVerse::class)
    ->orderBy('sort_order');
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
		 * Poetry Images
		 */
		$this->addMediaCollection('poetry_images');

		/**
		 * Audio Recitations
		 */
		$this->addMediaCollection('audio');

		/**
		 * Videos
		 */
		$this->addMediaCollection('videos');

		/**
		 * Featured Image
		 */
		$this->addMediaCollection('featured_image')
			->singleFile();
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

	protected static function booted()
	{
		static::saving(function ($poetry) {

			$searchData = [

				$poetry->title_urdu,
				$poetry->title_english,

				$poetry->content_urdu,
				$poetry->content_english,

				$poetry->roman_urdu,

				$poetry->radeef,
				$poetry->qafia,
				$poetry->beher,

				optional($poetry->poet)->name_urdu,
				optional($poetry->poet)->name_english,

			];

			$poetry->search_index =
				implode(' ', array_filter($searchData));
		});
	}

	public function stanzas(): HasMany
		{
			return $this->hasMany(PoetryStanza::class)
				->orderBy('sort_order');
		}

	public function contexts(): HasMany
		{
			return $this->hasMany(PoetryContext::class)
				->orderBy('sort_order');
		}


	public function ungroupedVerses(): HasMany
		{
			return $this->hasMany(PoetryVerse::class)
				->whereNull('stanza_id')
				->orderBy('sort_order');
		}

}