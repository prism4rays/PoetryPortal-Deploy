<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

use App\Enums\VerificationStatus;
use App\Traits\HasVerificationStatus;


class PoetryVerse extends Model
{
    use HasFactory, HasVerificationStatus;

    /**
     * Mass assignable attributes.
     */


	protected $fillable = [
		'poetry_id',
		'stanza_id',

		'misra_1',
		'misra_2',

		'translation',
		'roman_urdu',
		'explanation',

		'sort_order',
		'verse_type',
		'is_published',
		'verification_status',
	];



    /**
     * Attribute casting.
     */
    protected function casts(): array
		{
			return [
				'is_published' => 'boolean',
				'verification_status' => VerificationStatus::class,
			];
		}

    /**
     * Relationships
     */

    public function poetry()
		{
			return $this->belongsTo(Poetry::class);
		}

	public function stanza(): BelongsTo
		{
			return $this->belongsTo(PoetryStanza::class, 'stanza_id');
		}

    protected static function booted(): void
    {
        static::creating(function (PoetryVerse $verse): void {
            if (blank($verse->poetry_id) && filled($verse->stanza_id)) {
                $verse->poetry_id = PoetryStanza::query()
                    ->whereKey($verse->stanza_id)
                    ->value('poetry_id');
            }
        });
    }


}