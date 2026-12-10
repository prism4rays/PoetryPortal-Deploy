<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Enums\VerificationStatus;
use App\Traits\HasVerificationStatus;

class PoetryContext extends Model
{

	use HasFactory, HasVerificationStatus;

    protected $fillable = [
        'poetry_id',
        'context_type',
        'content_urdu',
        'content_english',
        'sort_order',
        'verification_status',
    ];

	protected function casts(): array
		{
			return [

				'verification_status' => VerificationStatus::class,
			];
		}




    public function poetry(): BelongsTo
    {
        return $this->belongsTo(Poetry::class);
    }
}