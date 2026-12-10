<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'user_id',

        'commentable_id',
        'commentable_type',

        'parent_id',

        'comment',

        'is_approved',
        'is_spam',

        'ip_address',

        'is_published',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'is_spam' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Relationships
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function commentable()
    {
        return $this->morphTo();
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies()
	{
		return $this->hasMany(Comment::class, 'parent_id')
			->where('is_approved', true)
			->where('is_spam', false)
			->orderBy('created_at');
	}

	public function scopeApproved($query)
	{
		return $query
			->where('is_approved', true)
			->where('is_spam', false)
			->where('is_published', true);
	}
}