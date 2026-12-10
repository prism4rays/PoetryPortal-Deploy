<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Line extends Model
{
    use HasFactory;

    protected $fillable = [
        'stanza_id',
        'line_order',
        'text_urdu',
        'alignment_override',
    ];

    /**
     * Relationship: A line belongs to a stanza.
     */
    public function stanza(): BelongsTo
    {
        return $this->belongsTo(Stanza::class);
    }
}