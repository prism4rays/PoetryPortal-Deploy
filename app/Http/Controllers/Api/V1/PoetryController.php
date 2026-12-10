<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Poetry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PoetryResource;

class PoetryController extends Controller
{
    /**
     * List poetries.
     */
    public function index(Request $request)
    {
        $poetries = Poetry::query()

            ->with('poet')

            ->where('status', 'published')

            ->latest()

            ->paginate(20);

        return PoetryResource::collection(
            $poetries
        );
    }

    /**
     * Single poetry.
     */
    public function show(string $slug)
    {
        $poetry = Poetry::query()

            ->with([
                'poet',
                'verses',
                'tags',
            ])

            ->where('slug', $slug)

            ->firstOrFail();

        return new PoetryResource(
            $poetry
        );
    }
}