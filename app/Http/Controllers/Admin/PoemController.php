<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PoetryLayoutClassifierService;
use App\Models\Poem;
use App\Models\Stanza;
use App\Models\Line;

class PoemController extends Controller
{
    // Show Admin Poem Creation Form
    public function create()
    {
        return view('admin.poems.create');
    }

    // Store Poem with Granular Stanza, Band, and Misra Layouts
    public function store(Request $request, PoetryLayoutClassifierService $classifier)
    {
        $stanzasInput = $request->input('stanzas', []); // Nested array of stanzas and lines

        // Automatically detect form and layout mode
        $classification = $classifier->classify($stanzasInput);

        // Save Main Poem Record
        $poem = Poem::create([
            'title'       => $request->input('title'),
            'poet_id'     => $request->input('poet_id'),
            'form_type'   => $classification['form_type'],
            'layout_mode' => $classification['layout_mode'],
        ]);

        // Save Stanzas (Bands) and Lines (Misray) with granular options
        foreach ($stanzasInput as $stanzaIndex => $lines) {
            $stanza = Stanza::create([
                'poem_id'      => $poem->id,
                'stanza_order' => $stanzaIndex + 1,
            ]);

            foreach ($lines as $lineIndex => $lineText) {
                Line::create([
                    'stanza_id'   => $stanza->id,
                    'line_order'  => $lineIndex + 1,
                    'text_urdu'   => $lineText,
                    'alignment_override' => $request->input("align.{$stanzaIndex}.{$lineIndex}", 'right'),
                ]);
            }
        }

        return redirect()->route('admin.poems.index')
                         ->with('success', 'Poem saved successfully with granular layout configuration!');
    }
}