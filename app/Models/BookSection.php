<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookSection extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'poet_book_id',
        'title_urdu',
        'title_english',
        'slug',
        'description_urdu',
        'description_english',
        'sort_order',
        'is_published',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    /**
     * Relationships
     */

    public function book()
    {
        return $this->belongsTo(PoetBook::class, 'poet_book_id');
    }

    public function poetries()
    {
        return $this->hasMany(Poetry::class, 'book_section_id');
    }
}