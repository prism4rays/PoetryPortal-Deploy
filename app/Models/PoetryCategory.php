<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoetryCategory extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'title_urdu',
        'title_english',
        'slug',
        'description_urdu',
        'description_english',
        'icon',
        'is_featured',
        'is_published',
        'meta_title',
        'meta_description',
        'sort_order',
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

    public function poetries()
    {
        return $this->hasMany(Poetry::class);
    }
}