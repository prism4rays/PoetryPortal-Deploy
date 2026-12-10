<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Enums\VerificationStatus;
use App\Traits\HasVerificationStatus;

class PoetryStanza extends Model
{
    use HasFactory, HasVerificationStatus;

    protected $fillable = [
        'poetry_id',
        'stanza_heading',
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
        return $this->belongsTo(Poetry::class, 'poetry_id');
    }

    public function verses(): HasMany
    {
        return $this->hasMany(
            PoetryVerse::class,
            'stanza_id'
        )->orderBy('sort_order');
    }
}
