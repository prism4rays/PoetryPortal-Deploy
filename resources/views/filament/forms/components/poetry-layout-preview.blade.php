@php
    $stanzas = is_array($stanzas ?? null) ? $stanzas : [];
    $legacyVerses = is_array($legacyVerses ?? null) ? $legacyVerses : [];

    // Extract non-empty lines from the current unsaved stanza data.
    $stanzaLines = collect($stanzas)
        ->map(function ($stanza) {
            return collect(data_get($stanza, 'verses', []))
                ->flatMap(function ($verse) {
                    return collect(['misra_1', 'misra_2'])
                        ->map(fn ($field) => trim((string) data_get($verse, $field)))
                        ->filter(fn ($line) => $line !== '')
                        ->values()
                        ->all();
                })
                ->values()
                ->all();
        })
        ->filter(fn ($lines) => $lines !== [])
        ->values()
        ->all();

    // Match the public resolver: use legacy verses only when
    // no structured stanza contains actual verse lines.
    if ($stanzaLines === []) {
        $stanzaLines = collect($legacyVerses)
            ->map(function ($verse) {
                return collect(['misra_1', 'misra_2'])
                    ->map(fn ($field) => trim((string) data_get($verse, $field)))
                    ->filter(fn ($line) => $line !== '')
                    ->values()
                    ->all();
            })
            ->filter(fn ($lines) => $lines !== [])
            ->values()
            ->all();
    }

    // Resolve using the same priority as the public poem page.
    $selectedLayout = app(
        \App\Services\PoetryLayoutResolverService::class
    )->resolveValues(
        $get('layout_type') ?? 'auto',
        $bookLayoutType ?? 'auto',
        $poemType ?? null,
        $stanzaLines
    )->value;


    $labels = [
        'auto' => 'Automatic — determined by poetry genre',
        'fard_sher' => 'Sher',
        'ghazal' => 'Ghazal',
        'rubai' => 'Rubai',
        'qita' => 'Qita',
        'musaddas' => 'Musaddas',
        'mukhammas' => 'Mukhammas',
        'nazm' => 'Nazm (Paband / Azad)',
        'haiku' => 'Haiku',
        'mahiya' => 'Mahiya',
        'tappay' => 'Tappay',
    ];

    $hasStructuredContent = collect($stanzas)->contains(
        fn ($stanza) => collect(data_get($stanza, 'verses', []))->contains(
            fn ($verse) => filled(data_get($verse, 'misra_1'))
                || filled(data_get($verse, 'misra_2'))
        )
    );

    $previewVerses = collect($legacyVerses)
        ->filter(
            fn ($verse) => filled(data_get($verse, 'misra_1'))
                || filled(data_get($verse, 'misra_2'))
        );
@endphp
<div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-900" dir="rtl">
    <div class="mb-4 flex items-center justify-between gap-3">
        <div>
            <strong class="text-base">{{ $labels[$selectedLayout] ?? $labels['auto'] }}</strong>
            @if (filled($poemTitle ?? null))
                <p class="mt-1 text-sm text-gray-500">{{ $poemTitle }}</p>
            @endif
        </div>
        <span class="text-xs text-gray-500">Live preview</span>
    </div>

    @if ($hasStructuredContent)
        <div @class([
            'space-y-5',
            'grid grid-cols-1 gap-5 space-y-0 md:grid-cols-2' => $selectedLayout === 'ghazal',
            'mx-auto max-w-2xl text-center' => in_array($selectedLayout, ['fard_sher', 'rubai', 'qita', 'haiku', 'mahiya', 'tappay'], true),
			'mx-auto max-w-3xl' => in_array( $selectedLayout,  ['nazm', 'musaddas', 'mukhammas'], true),
		    ])>
            @foreach ($stanzas as $stanzaIndex => $stanza)
                @php
                    $stanzaVerses = collect(data_get($stanza, 'verses', []))
                        ->filter(fn ($verse) => filled(data_get($verse, 'misra_1')) || filled(data_get($verse, 'misra_2')));
                @endphp
                @if ($stanzaVerses->isNotEmpty())
                    <section @class([
                        'rounded-lg p-4',
                        'border-b border-dashed border-gray-300 dark:border-gray-700' => in_array($selectedLayout, ['musaddas', 'mukhammas']),
                        'text-center' => $selectedLayout !== 'nazm',
                    ])>
                        @if (filled(data_get($stanza, 'stanza_heading')))
                            <h4 class="mb-3 text-sm font-semibold text-gray-600 dark:text-gray-300">{{ data_get($stanza, 'stanza_heading') }}</h4>
                        @elseif (in_array($selectedLayout, ['musaddas', 'mukhammas']))
                            <p class="mb-3 text-xs text-gray-400">بند {{ $stanzaIndex + 1 }}</p>
                        @endif

                        <div class="space-y-3 text-base leading-loose">
                            @foreach ($stanzaVerses as $verse)
                                <div @class([
                                    'rounded-md bg-gray-50 px-3 py-2 dark:bg-gray-800' => $selectedLayout === 'ghazal',
                                    'text-center' => $selectedLayout !== 'nazm',
                                    'pr-5' => $selectedLayout === 'nazm',
                                ])>
                                    @if (filled(data_get($verse, 'misra_1')))
                                        <p>{{ data_get($verse, 'misra_1') }}</p>
                                    @endif
                                    @if (filled(data_get($verse, 'misra_2')))
                                        <p>{{ data_get($verse, 'misra_2') }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    @elseif ($previewVerses->isNotEmpty())
        <div @class([
            'space-y-3',
            'grid grid-cols-1 gap-4 space-y-0 md:grid-cols-2' => $selectedLayout === 'ghazal',
			'mx-auto max-w-2xl text-center' => in_array($selectedLayout, ['fard_sher', 'haiku', 'mahiya', 'tappay', 'rubai', 'qita']),
			'mx-auto max-w-3xl' => in_array($selectedLayout, ['nazm', 'musaddas', 'mukhammas']),
        ])>
            @foreach ($previewVerses as $verse)
                <div @class([
                    'rounded-md bg-gray-50 px-4 py-3 dark:bg-gray-800' => $selectedLayout === 'ghazal',
                    'text-center' => $selectedLayout !== 'nazm',
                    'pr-5' => $selectedLayout === 'nazm',
                ])>
                    @if (filled(data_get($verse, 'misra_1')))
                        <p>{{ data_get($verse, 'misra_1') }}</p>
                    @endif
                    @if (filled(data_get($verse, 'misra_2')))
                        <p>{{ data_get($verse, 'misra_2') }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-lg bg-gray-50 px-4 py-8 text-center text-sm text-gray-500 dark:bg-gray-800">
            ابھی مصرعے درج نہیں کیے گئے۔ Content یا Stanzas & Bands ٹیب میں شعر شامل کریں؛ وہ یہاں خود ظاہر ہوں گے۔
        </div>
    @endif

    <p class="mt-4 border-t border-gray-200 pt-3 text-xs text-gray-500 dark:border-gray-700">
        Preview uses the current unsaved form text. The public poem page remains unchanged until you save the record.
    </p>
</div>