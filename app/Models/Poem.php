<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Poem extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'poet_id',
        'form_type',
        'layout_mode',
    ];

    /**
     * Relationship: A poem has many stanzas (Bands).
     */
    public function stanzas(): HasMany
    {
        return $this->hasMany(Stanza::class)->orderBy('stanza_order');
    }

    /**
     * Relationship: A poem belongs to a poet.
     */
    public function poet(): BelongsTo
    {
        // Adjust model name if your poet model is named differently (e.g., Author)
        return $this->belongsTo(Poet::class);
    }
}