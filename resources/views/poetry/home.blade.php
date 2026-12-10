
@extends('poetry.layout')

@section('title', 'بزمِ سخن | اردو شاعری کا ادبی ذخیرہ')

@section('content')

@php
    // A search visit gets a focused results layout; the homepage modules are shown
    // only on a clean landing-page visit.
    $isSearchResultsPage = request()->hasAny([
        'q',
        'poet_q',
        'poet_id',
        'book_id',
        'type',
        'search_mode',
    ]);
@endphp

@php
    $highlightSearch = static function ($value, $highlightClass = 'search-highlight') use ($search) {
        $value = (string) ($value ?? '');

        if ($search === '') {
            return e($value);
        }

        $pattern = '/(' . preg_quote($search, '/') . ')/iu';
        $parts = preg_split($pattern, $value, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            return e($value);
        }

        return collect($parts)->map(function ($part, $index) use ($highlightClass) {
            if ($index % 2 === 1) {
                return '<mark class="' . e($highlightClass) . '">' . e($part) . '</mark>';
            }

            return e($part);
        })->implode('');
    };
@endphp

@if (!$isSearchResultsPage)

<section class="hero" id="home">
    <div class="hero-content content-width">
        <div class="hero-copy">
            <h1>اردو شاعری کی دنیا</h1>
            <p class="hero-description">
                اپنے پسندیدہ شاعر، شعری مجموعے اور کلام تک ایک ہی جگہ سے رسائی حاصل کیجیے۔
            </p>

            <nav class="top-poet-quicklinks" aria-label="سرِفہرست شعرا">
                <span>سرِفہرست شعرا:</span>
                @foreach ($topPoets as $topPoet)
                    <a href="{{ route('poet.show', $topPoet->slug) }}" title="{{ number_format($topPoet->poetries_count) }} شائع شدہ کلام">
                        {{ $topPoet->name_urdu }}
                    </a>
                @endforeach
            </nav>

        </div>
    </div>
</section>

<section class="homepage-workspace content-width" aria-label="تلاش اور منتخب شاعری">

    <section class="featured-reading" id="featured-iqbal">
        <div class="section-heading">
            <span class="section-kicker">منتخب مطالعہ</span>
            <h2>علامہ اقبال کا منتخب کلام</h2>
            <p>اقبال کے شعری ذخیرے سے چند منتخب اشعار اور مکمل کلام تک رسائی۔</p>
        </div>

        @if ($featuredIqbalPoetries->isNotEmpty())
            <div class="featured-poetry-carousel" data-featured-carousel data-autoplay-carousel>
                @foreach ($featuredIqbalPoetries as $featuredPoem)
                    <article class="featured-poetry-slide" data-featured-slide @if (!$loop->first) hidden @endif>
                        <div class="featured-poetry-topline">
                            <span>کلامِ اقبال</span>
                            @if ($featuredPoem->book)
                                <a href="{{ route('book.show', $featuredPoem->book->slug) }}">{{ $featuredPoem->book->title_urdu }}</a>
                            @endif
                        </div>

                        <h3>
                            <a href="{{ route('poem.show', $featuredPoem->slug) }}">
                                {{ $featuredPoem->title_urdu ?: 'منتخب کلام' }}
                            </a>
                        </h3>

                        @if ($featuredPoem->poem_sub_title)
                            <p class="featured-poetry-subtitle">{{ $featuredPoem->poem_sub_title }}</p>
                        @endif

                        <div class="featured-poetry-verses">
                            @foreach ($featuredPoem->verses->take(4) as $verse)
                                @if (filled($verse->misra_1))
                                    <p>{{ $verse->misra_1 }}</p>
                                @endif
                                @if (filled($verse->misra_2))
                                    <p>{{ $verse->misra_2 }}</p>
                                @endif
                            @endforeach
                        </div>

                        <div class="featured-poetry-footer">
                            <span>علامہ محمد اقبال</span>
                            <a href="{{ route('poem.show', $featuredPoem->slug) }}">مکمل کلام پڑھیں ←</a>
                        </div>
                    </article>
                @endforeach

                @if ($featuredIqbalPoetries->count() > 1)
                    <div class="featured-poetry-controls" aria-label="منتخب کلام کی تبدیلی">
                        <button type="button" data-featured-prev aria-label="پچھلا کلام">→</button>
                        <span data-featured-counter>1 / {{ $featuredIqbalPoetries->count() }}</span>
                        <button type="button" data-featured-next aria-label="اگلا کلام">←</button>
                    </div>
                @endif
            </div>
        @else
            <div class="featured-poetry-empty">
                <p>علامہ اقبال کے شائع شدہ کلام کا انتخاب فی الحال دستیاب نہیں۔</p>
                <a href="{{ route('home') }}#poets">شعرا کی فہرست دیکھیں ←</a>
            </div>
        @endif
    </section>
</section>

@endif {{-- End homepage introduction and featured-poetry blocks --}}

@if ($selectedPoet || $search !== '' || $selectedType !== '' || $poetSearchTerm !== '')
<section class="results-section content-width" id="poems">
    <div class="section-heading">
        <span class="section-kicker">آپ کا منتخب کردہ ذخیرہ</span>
        <h2>
            @if ($selectedBook)
                {{ $selectedBook->title_urdu }}
            @elseif ($selectedPoet)
                {{ $selectedPoet->name_urdu }}
            @elseif ($search !== '')
                تلاش کے نتائج
            @elseif ($poetSearchTerm !== '')
                شعرا کے نتائج
            @else
                تلاش کے نتائج
            @endif
        </h2>
        @if ($selectedPoet)
            <p>{{ $selectedPoet->name_urdu }}</p>
        @endif
    </div>

    @if (($poetries && $poetries->count()) || ($poetSearchResults && $poetSearchResults->count()))
        @if ($poetries && $poetries->count())
        <div class="results-meta">
            <span>کل نتائج: {{ number_format($poetries->total()) }}</span>
            <span>صفحہ {{ $poetries->currentPage() }} از {{ $poetries->lastPage() }}</span>
        </div>
        @endif

        @if ($poetSearchResults && $poetSearchResults->count())
            <div class="poet-search-results">
                <div class="search-reference-heading">
                    <h3>آپ کی تلاش سے ملتے جلتے شعرا</h3>
                    <p>{{ number_format($poetSearchResults->total()) }} شاعر ملے — ہر شاعر کی کتابیں اور کلام ملاحظہ کریں۔</p>
                </div>

                <div class="poet-search-grid">
                    @foreach ($poetSearchResults as $matchingPoet)
                        <article class="poet-search-card">
                            <div class="poet-search-card-heading">
                                <h3>
                                    <a href="{{ route('poet.show', $matchingPoet->slug) }}">
                                        {{ $matchingPoet->name_urdu }}
                                    </a>
                                </h3>
                                @if ($matchingPoet->name_english)
                                    <span>{{ $matchingPoet->name_english }}</span>
                                @endif
                                @if ($matchingPoet->takhallus)
                                    <small>تخلص: {{ $matchingPoet->takhallus }}</small>
                                @endif
                            </div>

                            <div class="poet-search-counts">
                                <span>{{ number_format($matchingPoet->poetries_count) }} کلام</span>
                                <span>{{ number_format($matchingPoet->books->count()) }} کتب</span>
                            </div>

                            @if ($matchingPoet->books->isNotEmpty())
                                <div class="poet-search-books">
                                    <strong>کتب اور شعری مجموعے</strong>
                                    <ul>
                                        @foreach ($matchingPoet->books as $matchingBook)
                                            <li>
                                                <a href="{{ route('book.show', $matchingBook->slug) }}">
                                                    {{ $matchingBook->title_urdu }}
                                                </a>
                                                <span>{{ number_format($matchingBook->poetries_count) }} کلام</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <p class="poet-search-no-books">اس شاعر کے لیے کوئی شائع شدہ کتاب درج نہیں۔</p>
                            @endif

                            <a class="poet-search-open" href="{{ route('poet.show', $matchingPoet->slug) }}">
                                شاعر کا تمام کلام دیکھیں ←
                            </a>
                        </article>
                    @endforeach
                </div>

                <div class="pagination">{{ $poetSearchResults->links() }}</div>
            </div>
        @endif

        @if ($poetries && $poetries->count())
        @if ($search !== '')
            @php
                $featuredSearchPoem = $poetries->first();
                $additionalSearchPoetries = $poetries->skip(1);
            @endphp

            <div class="search-results-intro">
                <span>تلاش کا لفظ یا عبارت:</span>
                <strong><mark class="search-highlight">{{ $search }}</mark></strong>
                <span>— {{ number_format($poetries->total()) }} متعلقہ کلام</span>
            </div>

            @if ($featuredSearchPoem)
                <article class="poem-card search-featured-card">
                    <div class="search-result-badge">مکمل کلام</div>

                    <h3 class="poem-title">
                        <a href="{{ route('poem.show', $featuredSearchPoem->slug) }}?q={{ urlencode($search) }}">
                            {!! $highlightSearch($featuredSearchPoem->title_urdu ?: 'بلا عنوان') !!}
                        </a>
                    </h3>

                    @if ($featuredSearchPoem->poem_sub_title)
                        <p class="poem-subtitle">{!! $highlightSearch($featuredSearchPoem->poem_sub_title) !!}</p>
                    @endif

                    <div class="search-result-meta">
                        @if ($featuredSearchPoem->poet)
                            <a href="{{ route('poet.show', $featuredSearchPoem->poet->slug) }}">
                                شاعر: {{ $featuredSearchPoem->poet->name_urdu }}
                            </a>
                        @endif
                        @if ($featuredSearchPoem->book)
                            <a href="{{ route('book.show', $featuredSearchPoem->book->slug) }}">
                                کتاب: {{ $featuredSearchPoem->book->title_urdu }}
                            </a>
                        @endif
                    </div>

                    <div class="verses search-complete-poem">
                        @foreach ($featuredSearchPoem->verses as $verse)
                            <div class="couplet" id="verse-{{ $verse->id }}">
                                @if (filled($verse->misra_1))
                                    <p>{!! $highlightSearch($verse->misra_1) !!}</p>
                                @endif
                                @if (filled($verse->misra_2))
                                    <p>{!! $highlightSearch($verse->misra_2) !!}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="poem-card-links">
                        <a href="{{ route('poem.show', $featuredSearchPoem->slug) }}?q={{ urlencode($search) }}">
                            مکمل کلام کا الگ صفحہ کھولیں ←
                        </a>
                        @if ($featuredSearchPoem->poet)
                            <a href="{{ route('poet.show', $featuredSearchPoem->poet->slug) }}">
                                شاعر کا تمام کلام
                            </a>
                        @endif
                        @if ($featuredSearchPoem->book)
                            <a href="{{ route('book.show', $featuredSearchPoem->book->slug) }}">
                                کتاب کے تمام کلام
                            </a>
                        @endif
                    </div>
                </article>
            @endif

            @if ($additionalSearchPoetries->isNotEmpty())
                <div class="search-reference-heading">
                    <h3>اسی لفظ یا عبارت کے دیگر مقامات</h3>
                    <p>ہر حوالہ کھول کر متعلقہ شعر اور مکمل کلام تک پہنچیں۔</p>
                </div>

                <div class="search-reference-list">
                    @foreach ($additionalSearchPoetries as $poem)
                        @php
                            $matchingVerses = $poem->verses->filter(function ($verse) use ($search) {
                                return mb_stripos((string) $verse->misra_1, $search) !== false
                                    || mb_stripos((string) $verse->misra_2, $search) !== false;
                            })->take(2);

                            $poemUrl = route('poem.show', $poem->slug) . '?q=' . urlencode($search);
                        @endphp

                        <article class="search-reference-card">
                            <div class="search-reference-content">
                                <h4>
                                    <a href="{{ $poemUrl }}">
                                        {!! $highlightSearch($poem->title_urdu ?: 'بلا عنوان') !!}
                                    </a>
                                </h4>

                                @if ($matchingVerses->isNotEmpty())
                                    @foreach ($matchingVerses as $verse)
                                        <a class="search-reference-line"
                                           href="{{ $poemUrl }}#verse-{{ $verse->id }}">
                                            @if (filled($verse->misra_1))
                                                <span>{!! $highlightSearch($verse->misra_1, 'search-reference-highlight') !!}</span>
                                            @endif
                                            @if (filled($verse->misra_2))
                                                <span>{!! $highlightSearch($verse->misra_2, 'search-reference-highlight') !!}</span>
                                            @endif
                                            <small>یہ شعر کھولیں ↗</small>
                                        </a>
                                    @endforeach
                                @else
                                    <p class="search-reference-note">تلاش کا لفظ عنوان، شاعر یا کتاب کے نام میں ملا ہے۔</p>
                                @endif

                                <div class="search-result-meta">
                                    @if ($poem->poet)
                                        <a href="{{ route('poet.show', $poem->poet->slug) }}">
                                            شاعر: {{ $poem->poet->name_urdu }}
                                        </a>
                                    @endif
                                    @if ($poem->book)
                                        <a href="{{ route('book.show', $poem->book->slug) }}">
                                            کتاب: {{ $poem->book->title_urdu }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <a class="search-open-poem" href="{{ $poemUrl }}">مکمل کلام دیکھیں ←</a>
                        </article>
                    @endforeach
                </div>
            @endif
        @else
        <div class="poems-container">
            @foreach ($poetries as $poem)
                <article class="poem-card">
                    <div class="poem-number">
                        {{ number_format($poetries->firstItem() + $loop->index) }}
                    </div>

                    <h3 class="poem-title">
                        <a href="{{ route('poem.show', $poem->slug) }}">
                            {{ $poem->title_urdu ?: 'بلا عنوان' }}
                        </a>
                    </h3>

                    @if ($poem->poem_sub_title)
                        <p class="poem-subtitle">{!! $highlightSearch($poem->poem_sub_title) !!}</p>
                    @endif

                    <div class="verses">
                        @foreach ($poem->verses->take(4) as $verse)
                            <div class="couplet">
                                <p>{!! $highlightSearch($verse->misra_1) !!}</p>
                                @if ($verse->misra_2)
                                    <p>{!! $highlightSearch($verse->misra_2) !!}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="poem-card-links">
                        @if ($poem->poet)
                            <a href="{{ route('poet.show', $poem->poet->slug) }}">
                                {{ $poem->poet->name_urdu }}
                            </a>
                        @endif

                        @if ($poem->book)
                            <a href="{{ route('book.show', $poem->book->slug) }}">
                                {{ $poem->book->title_urdu }}
                            </a>
                        @endif

                        <a href="{{ route('poem.show', $poem->slug) }}">مکمل کلام پڑھیں ←</a>
                    </div>
                </article>
            @endforeach
        </div>

        @endif
        <div class="pagination">{{ $poetries->links() }}</div>
        @endif
    @else
        <div class="empty-panel">
            <span class="empty-symbol">۞</span>
            <h3>{{ $poetSearchTerm !== '' && $search === '' ? 'کوئی شاعر نہیں ملا' : 'کوئی نتیجہ نہیں ملا' }}</h3>
            <p>اپنے انتخاب یا تلاش کے الفاظ تبدیل کر کے دوبارہ کوشش کیجیے۔</p>
        </div>
    @endif
</section>
@endif


@if (!$isSearchResultsPage)

<section class="discovery-section content-width" id="discover-poets">
    <div class="section-heading">
        <span class="section-kicker">ادبی شخصیات</span>
        <h2>شاعر دریافت کریں</h2>
        <p>ذخیرے میں سب سے زیادہ شائع شدہ کلام رکھنے والے شعرا سے تعارف حاصل کریں۔</p>
    </div>
    @if($discoveryPoets->isNotEmpty())
        <div class="discovery-carousel" data-featured-carousel data-autoplay-carousel>
            @foreach($discoveryPoets as $discoveryPoet)
                <article class="discovery-slide" data-featured-slide @if(!$loop->first) hidden @endif>
                    <span class="discovery-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3><a href="{{ route('poet.show', $discoveryPoet->slug) }}">{{ $discoveryPoet->name_urdu }}</a></h3>
                    @if($discoveryPoet->name_english)
                        <p class="discovery-english">{{ $discoveryPoet->name_english }}</p>
                    @endif
                    <p>{{ number_format($discoveryPoet->poetries_count) }} شائع شدہ کلام</p>
                    <a class="discovery-open" href="{{ route('poet.show', $discoveryPoet->slug) }}">شاعر کا تعارف اور کلام دیکھیں ←</a>
                </article>
            @endforeach
            @if($discoveryPoets->count() > 1)
                <div class="discovery-controls">
                    <button type="button" data-featured-prev aria-label="پچھلا شاعر">→</button>
                    <span data-featured-counter>1 / {{ $discoveryPoets->count() }}</span>
                    <button type="button" data-featured-next aria-label="اگلا شاعر">←</button>
                </div>
            @endif
        </div>
    @endif
</section>

<section class="discovery-section content-width" id="discover-books">
    <div class="section-heading">
        <span class="section-kicker">کتب خانہ</span>
        <h2>نمایاں شعری مجموعے</h2>
        <p>شائع شدہ کتابوں میں شامل کلام اور ان کے شعرا تک براہِ راست رسائی۔</p>
    </div>
    @if($discoveryBooks->isNotEmpty())
        <div class="discovery-carousel" data-featured-carousel data-autoplay-carousel>
            @foreach($discoveryBooks as $discoveryBook)
                <article class="discovery-slide" data-featured-slide @if(!$loop->first) hidden @endif>
                    <span class="discovery-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3><a href="{{ route('book.show', $discoveryBook->slug) }}">{{ $discoveryBook->title_urdu }}</a></h3>
                    @if($discoveryBook->poet)
                        <p>شاعر: <a href="{{ route('poet.show', $discoveryBook->poet->slug) }}">{{ $discoveryBook->poet->name_urdu }}</a></p>
                    @endif
                    <p>{{ number_format($discoveryBook->poetries_count) }} شائع شدہ کلام</p>
                    <a class="discovery-open" href="{{ route('book.show', $discoveryBook->slug) }}">کتاب کا مواد دیکھیں ←</a>
                </article>
            @endforeach
            @if($discoveryBooks->count() > 1)
                <div class="discovery-controls">
                    <button type="button" data-featured-prev aria-label="پچھلی کتاب">→</button>
                    <span data-featured-counter>1 / {{ $discoveryBooks->count() }}</span>
                    <button type="button" data-featured-next aria-label="اگلی کتاب">←</button>
                </div>
            @endif
        </div>
    @endif
</section>

<section class="discovery-section content-width" id="literary-discoveries">
    <div class="section-heading">
        <span class="section-kicker">ادبی دریافت</span>
        <h2>کلام کے چند نئے دریچے</h2>
        <p>ذخیرے میں حال ہی میں شامل کیے گئے شائع شدہ کلام سے منتخب جھلکیاں۔</p>
    </div>
    @if($discoveryPoetries->isNotEmpty())
        <div class="discovery-carousel discovery-poetry-carousel" data-featured-carousel data-autoplay-carousel>
            @foreach($discoveryPoetries as $discoveryPoem)
                <article class="discovery-slide" data-featured-slide @if(!$loop->first) hidden @endif>
                    <span class="discovery-index">ادبی دریافت {{ $loop->iteration }}</span>
                    <h3><a href="{{ route('poem.show', $discoveryPoem->slug) }}">{{ $discoveryPoem->title_urdu ?: 'بلا عنوان' }}</a></h3>
                    <div class="discovery-byline">
                        @if($discoveryPoem->poet)
                            <a href="{{ route('poet.show', $discoveryPoem->poet->slug) }}">{{ $discoveryPoem->poet->name_urdu }}</a>
                        @endif
                        @if($discoveryPoem->book)
                            <span>کتاب: <a href="{{ route('book.show', $discoveryPoem->book->slug) }}">{{ $discoveryPoem->book->title_urdu }}</a></span>
                        @endif
                    </div>
                    <div class="discovery-verses">
                        @foreach($discoveryPoem->verses as $discoveryVerse)
                            @if(filled($discoveryVerse->misra_1))
                                <p>{{ $discoveryVerse->misra_1 }}</p>
                            @endif
                            @if(filled($discoveryVerse->misra_2))
                                <p>{{ $discoveryVerse->misra_2 }}</p>
                            @endif
                        @endforeach
                    </div>
                    <a class="discovery-open" href="{{ route('poem.show', $discoveryPoem->slug) }}">مکمل کلام پڑھیں ←</a>
                </article>
            @endforeach
            @if($discoveryPoetries->count() > 1)
                <div class="discovery-controls">
                    <button type="button" data-featured-prev aria-label="پچھلا کلام">→</button>
                    <span data-featured-counter>1 / {{ $discoveryPoetries->count() }}</span>
                    <button type="button" data-featured-next aria-label="اگلا کلام">←</button>
                </div>
            @endif
        </div>
    @endif
</section>

<section class="directory-section content-width" id="poets">
    <div class="section-heading">
        <span class="section-kicker">ادبی رہنمائی</span>
        <h2>منتخب اور معروف شعرا</h2>
        <p>ذخیرے میں نمایاں قرار دیے گئے شعرا کا انتخاب۔</p>
    </div>

    <div class="poet-grid">
        @forelse ($featuredPoets as $poet)
            <article class="poet-tile">
                <span class="poet-tile-mark">✦</span>
                <h3>{{ $poet->name_urdu }}</h3>
                @if ($poet->name_english)
                    <p>{{ $poet->name_english }}</p>
                @endif
                <a class="text-button" href="{{ route('poet.show', $poet->slug) }}">
                    شاعر کا صفحہ
                </a>
            </article>
        @empty
            <p class="empty-message">فی الحال کوئی نمایاں شاعر منتخب نہیں کیا گیا۔</p>
        @endforelse
    </div>
</section>

<section class="new-poets-section content-width">
    <div class="section-heading">
        <span class="section-kicker">تازہ اضافہ</span>
        <h2>نئے شامل ہونے والے شعرا</h2>
    </div>

    <div class="poet-grid">
        @forelse ($newPoets as $poet)
            <article class="poet-tile">
                <span class="poet-tile-mark">✧</span>
                <h3>{{ $poet->name_urdu }}</h3>
                @if ($poet->name_english)
                    <p>{{ $poet->name_english }}</p>
                @endif
                <a class="text-button" href="{{ route('poet.show', $poet->slug) }}">
                    شاعر کا صفحہ
                </a>
            </article>
        @empty
            <p class="empty-message">فی الحال نئے شعرا دستیاب نہیں۔</p>
        @endforelse
    </div>
</section>

<section class="directory-section content-width" id="alphabetical">
    <div class="section-heading">
        <span class="section-kicker">مکمل فہرست</span>
        <h2>تمام شعرا — حروفِ تہجی کے مطابق</h2>
        <p>فہرست میں موجود کسی بھی شاعر کے نام پر کلک کریں۔</p>
    </div>

    <div class="alphabetical-list">
        @foreach ($alphabeticalPoets as $poet)
            <a href="{{ route('poet.show', $poet->slug) }}" class="alphabetical-item">
                {{ $poet->name_urdu }}
                @if ($poet->name_english)
                    <small>{{ $poet->name_english }}</small>
                @endif
            </a>
        @endforeach
    </div>
</section>

<section class="latest-section" id="latest">
    <div class="content-width">
        <div class="section-heading">
            <span class="section-kicker">ذخیرے سے انتخاب</span>
            <h2>تازہ شامل کیا گیا کلام</h2>
        </div>

        <div class="latest-grid">
            @forelse ($latestPoetries as $poem)
                <article class="latest-card">
                    <span class="latest-label">کلام</span>
                    <h3>
                        <a href="{{ route('poem.show', $poem->slug) }}">
                            {{ $poem->title_urdu ?: 'بلا عنوان' }}
                        </a>
                    </h3>

                    @if ($poem->poem_sub_title)
                        <p class="poem-subtitle">{{ $poem->poem_sub_title }}</p>
                    @endif

                    @foreach ($poem->verses->take(2) as $verse)
                        <p class="latest-verse">{{ $verse->misra_1 }}</p>
                        @if ($verse->misra_2)
                            <p class="latest-verse">{{ $verse->misra_2 }}</p>
                        @endif
                    @endforeach

                    <a class="read-more" href="{{ route('poem.show', $poem->slug) }}">
                        مکمل کلام پڑھیں ←
                    </a>
                </article>
            @empty
                <p class="empty-message">فی الحال کوئی کلام دستیاب نہیں۔</p>
            @endforelse
        </div>
    </div>
</section>

@endif {{-- End homepage discovery and directory blocks --}}

@endsection

@section('footer_stats')
    <div class="footer-stats-inner content-width">
        <div><strong>{{ number_format($poetCount) }}</strong><span>شعرا</span></div>
        <div><strong>{{ number_format($bookCount) }}</strong><span>کتب</span></div>
        <div><strong>{{ number_format($poemCount) }}</strong><span>منتخب کلام</span></div>
    </div>
@endsection