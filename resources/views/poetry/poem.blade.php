@extends('poetry.layout')

@php
    $pageTitle = $poem->title_urdu
        ?? $poem->poem_title
        ?? 'کلام';

    $poet = $poem->poet;
    $book = $poem->book;
    $search = $search ?? '';

    $highlightSearch = static function ($value) use ($search) {
        $value = (string) ($value ?? '');

        if ($search === '') {
            return e($value);
        }

        $pattern = '/(' . preg_quote($search, '/') . ')/iu';
        $parts = preg_split($pattern, $value, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            return e($value);
        }

        return collect($parts)->map(function ($part, $index) {
            return $index % 2 === 1
                ? '<mark class="search-highlight">' . e($part) . '</mark>'
                : e($part);
        })->implode('');
    };
@endphp

@section('title', $pageTitle . ' | بزمِ سخن')

@section('meta_description', $pageTitle . ' — شاعر: ' . ($poet?->name_urdu ?? ''))

@section('content')
<section class="detail-page">
    <div class="detail-container">

        <div class="detail-breadcrumb">
            <a href="{{ route('home') }}">صفحۂ اول</a>

            @if($poet)
                <span>←</span>
                <a href="{{ route('poet.show', $poet->slug) }}">
                    {{ $poet->name_urdu }}
                </a>
            @endif

            @if($book)
                <span>←</span>
                <a href="{{ route('book.show', $book->slug) }}">
                    {{ $book->title_urdu }}
                </a>
            @endif
        </div>

        <header class="detail-header">
            <h1>{!! $highlightSearch($pageTitle) !!}</h1>

            @if($poem->poem_subtitle)
                <p>{{ $poem->poem_subtitle }}</p>
            @endif

            @if($poet)
                <p>
                    شاعر:
                    <a href="{{ route('poet.show', $poet->slug) }}">
                        {{ $poet->name_urdu }}
                    </a>
                </p>
            @endif

            @if($book)
                <p>
                    کتاب:
                    <a href="{{ route('book.show', $book->slug) }}">
                        {{ $book->title_urdu }}
                    </a>
                </p>
            @endif
        </header>

        @php
			$layoutType = app(
				\App\Services\PoetryLayoutResolverService::class
			)->resolve($poem)->value;

			$stanzas = $poem->stanzas;

			$hasStanzas = $stanzas->contains(function ($stanza) {
				return $stanza->verses->contains(function ($verse) {
					return filled($verse->misra_1) || filled($verse->misra_2);
				});
			});
		@endphp

        <div class="poem-content poetry-layout poetry-layout--{{ $layoutType }}" data-poetry-layout="{{ $layoutType }}">
            @if ($hasStanzas)
                @foreach ($stanzas as $stanza)
                    <section class="poetry-stanza-block" id="stanza-{{ $stanza->id }}">
                        @if (filled($stanza->stanza_heading))
                            <h2 class="poetry-stanza-heading">{{ $stanza->stanza_heading }}</h2>
                        @endif
                        <div class="poetry-stanza-verses">
                            @foreach ($stanza->verses as $verse)
                                <div class="poem-couplet poetry-verse" id="verse-{{ $verse->id }}">
                                    @if (filled($verse->misra_1))
                                        <div class="poem-misra-1">{!! $highlightSearch($verse->misra_1) !!}</div>
                                    @endif
                                    @if (filled($verse->misra_2))
                                        <div class="poem-misra-2">{!! $highlightSearch($verse->misra_2) !!}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                    @if (!$loop->last && in_array($layoutType, ['musaddas', 'mukhammas'], true))
                        <div class="poetry-band-separator" aria-hidden="true">۞</div>
                    @endif


                @endforeach
                @php
                    $unassignedVerses = $poem->verses->whereNull('stanza_id');
                @endphp
                @if ($unassignedVerses->isNotEmpty())
                    <section class="poetry-unassigned-verses" aria-label="Unassigned verses">
                        @foreach ($unassignedVerses as $verse)
                            <div class="poem-couplet poetry-verse" id="verse-{{ $verse->id }}">
                                @if (filled($verse->misra_1))<div class="poem-misra-1">{!! $highlightSearch($verse->misra_1) !!}</div>@endif
                                @if (filled($verse->misra_2))<div class="poem-misra-2">{!! $highlightSearch($verse->misra_2) !!}</div>@endif
                            </div>
                        @endforeach
                    </section>
                @endif
            @else
                @forelse($poem->verses as $verse)
                    <div class="poem-couplet poetry-verse" id="verse-{{ $verse->id }}">
                        @if(filled($verse->misra_1))
                            <div class="poem-misra-1">{!! $highlightSearch($verse->misra_1) !!}</div>
                        @endif
                        @if(filled($verse->misra_2))
                            <div class="poem-misra-2">{!! $highlightSearch($verse->misra_2) !!}</div>
                        @endif
                    </div>
                @empty
                    <p>اس کلام کے اشعار دستیاب نہیں ہیں۔</p>
                @endforelse
            @endif
        </div>


        <div class="detail-actions">
            @if($poet)
                <a href="{{ route('poet.show', $poet->slug) }}">
                    ← شاعر کے تمام کلام
                </a>
            @endif

            @if($book)
                <a href="{{ route('book.show', $book->slug) }}">
                    ← کتاب کے تمام کلام
                </a>
            @endif
        </div>

    </div>
</section>
@endsection