<?php

namespace App\Traits;

trait Searchable
{
    /**
     * Scope search.
     */
    public function scopeSearch($query, ?string $term)
    {
        if (!$term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {

            $q->where('search_index', 'LIKE', "%{$term}%");

            /**
             * Optional title support
             */

            if (
                in_array(
                    'title_urdu',
                    $this->fillable
                )
            ) {
                $q->orWhere(
                    'title_urdu',
                    'LIKE',
                    "%{$term}%"
                );
            }

            if (
                in_array(
                    'title_english',
                    $this->fillable
                )
            ) {
                $q->orWhere(
                    'title_english',
                    'LIKE',
                    "%{$term}%"
                );
            }

        });
    }
}