<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PoetryResource extends JsonResource
{
    /**
     * Transform resource into array.
     */
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'title_urdu' => $this->title_urdu,

            'title_english' => $this->title_english,

            'slug' => $this->slug,

            'content_urdu' => $this->content_urdu,

            'content_english' => $this->content_english,

            'roman_urdu' => $this->roman_urdu,

            'type' => $this->type,

            'views' => $this->views,

            'poet' => [
                'id' => optional($this->poet)->id,
                'name_urdu' => optional($this->poet)->name_urdu,
                'name_english' => optional($this->poet)->name_english,
            ],

            'featured_image' =>
                $this->getFirstMediaUrl(
                    'featured_image'
                ),

            'audio' =>
                $this->getFirstMediaUrl(
                    'audio'
                ),

            'created_at' => $this->created_at,
        ];
    }
}