<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stanza extends Model
{
    use HasFactory;

    protected $fillable = [
        'poem_id',
        'stanza_order',
        'layout_modifier',
    ];

    /**
     * Relationship: A stanza belongs to a poem.
     */
    public function poem(): BelongsTo
    {
        return $this->belongsTo(Poem::class);
    }

    /**
     * Relationship: A stanza has many lines (Misray).
     */
    public function lines(): HasMany
    {
        return $this->hasMany(Line::class)->orderBy('line_order');
    }
}