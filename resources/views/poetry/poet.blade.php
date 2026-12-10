
@extends('poetry.layout')

@section('title', $poet->name_urdu . ' | بزمِ سخن')

@section('meta_description', 'شاعر ' . $poet->name_urdu . ' کا تعارف، کتابیں اور کلام۔')

@section('content')

<section class="detail-hero">
    <div class="content-width">
        <p class="eyebrow">شعرا کا تعارف</p>
        <h1>{{ $poet->name_urdu }}</h1>

        @if ($poet->name_english)
            <p class="detail-english">{{ $poet->name_english }}</p>
        @endif

        @if ($poet->takhallus)
            <p>تخلص: {{ $poet->takhallus }}</p>
        @endif

        <div class="breadcrumb">
            <a href="{{ route('home') }}">صفحۂ اول</a>
            <span>←</span>
            <span>{{ $poet->name_urdu }}</span>
        </div>
    </div>
</section>

<div class="content-width detail-content">

    @if ($poet->bio_urdu ?? false)
        <section class="detail-panel">
            <h2>تعارف</h2>
            <div class="poet-biography">{{ $poet->bio_urdu }}</div>
        </section>
    @elseif ($poet->bio ?? false)
        <section class="detail-panel">
            <h2>تعارف</h2>
            <div class="poet-biography">{{ $poet->bio }}</div>
        </section>
    @endif

    <section class="detail-panel">
        <div class="section-heading">
            <span class="section-kicker">شعری مجموعے</span>
            <h2>{{ $poet->name_urdu }} کی کتابیں</h2>
        </div>

        <div class="book-grid">
            @forelse ($books as $book)
                <a href="{{ route('book.show', $book->slug) }}" class="book-tile">
                    <span class="book-mark">▤</span>
                    <h3>{{ $book->title_urdu }}</h3>

                    @if ($book->title_english)
                        <p>{{ $book->title_english }}</p>
                    @endif

                    <small>{{ number_format($book->poetries_count) }} کلام</small>
                    <span class="read-more">کتاب کھولیں ←</span>
                </a>
            @empty
                <p class="empty-message">اس شاعر کی کوئی شائع شدہ کتاب دستیاب نہیں۔</p>
            @endforelse
        </div>
    </section>

    <section class="detail-panel">
        <div class="section-heading">
            <span class="section-kicker">منتخب کلام</span>
            <h2>{{ $poet->name_urdu }} کا کلام</h2>
        </div>

        <div class="poems-container">
            @forelse ($poetries as $poem)
                <article class="poem-card">
                    <h3 class="poem-title">
                        <a href="{{ route('poem.show', $poem->slug) }}">
                            {{ $poem->title_urdu ?: 'بلا عنوان' }}
                        </a>
                    </h3>

                    @if ($poem->poem_sub_title)
                        <p class="poem-subtitle">{{ $poem->poem_sub_title }}</p>
                    @endif

                    @if ($poem->book)
                        <p class="poem-subtitle">
                            کتاب:
                            <a href="{{ route('book.show', $poem->book->slug) }}">
                                {{ $poem->book->title_urdu }}
                            </a>
                        </p>
                    @endif

                    <a class="read-more" href="{{ route('poem.show', $poem->slug) }}">
                        مکمل کلام پڑھیں ←
                    </a>
                </article>
            @empty
                <p class="empty-message">اس شاعر کا کلام ابھی دستیاب نہیں۔</p>
            @endforelse
        </div>

        <div class="pagination">{{ $poetries->links() }}</div>
    </section>

</div>

@endsection
