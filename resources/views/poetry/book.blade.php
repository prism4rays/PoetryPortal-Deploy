
@extends('poetry.layout')

@section('title', $book->title_urdu . ' | بزمِ سخن')

@section('meta_description', 'کتاب ' . $book->title_urdu . ' کا تعارف اور اس میں شامل شاعری۔')

@section('content')

<section class="detail-hero">
    <div class="content-width">
        <p class="eyebrow">شعری مجموعہ</p>
        <h1>{{ $book->title_urdu }}</h1>

        @if ($book->title_english)
            <p class="detail-english">{{ $book->title_english }}</p>
        @endif

        @if ($book->poet)
            <p class="book-author">
                شاعر:
                <a href="{{ route('poet.show', $book->poet->slug) }}">
                    {{ $book->poet->name_urdu }}
                </a>
            </p>
        @endif

        <div class="breadcrumb">
            <a href="{{ route('home') }}">صفحۂ اول</a>
            <span>←</span>
            @if ($book->poet)
                <a href="{{ route('poet.show', $book->poet->slug) }}">
                    {{ $book->poet->name_urdu }}
                </a>
                <span>←</span>
            @endif
            <span>{{ $book->title_urdu }}</span>
        </div>
    </div>
</section>

<div class="content-width detail-content">

    @if ($book->description_urdu ?? false)
        <section class="detail-panel">
            <h2>کتاب کا تعارف</h2>
            <div class="poet-biography">{{ $book->description_urdu }}</div>
        </section>
    @elseif ($book->description ?? false)
        <section class="detail-panel">
            <h2>کتاب کا تعارف</h2>
            <div class="poet-biography">{{ $book->description }}</div>
        </section>
    @endif

    <section class="detail-panel">
        <div class="section-heading">
            <span class="section-kicker">کتاب کا مواد</span>
            <h2>اس کتاب میں شامل کلام</h2>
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

                    <a class="read-more" href="{{ route('poem.show', $poem->slug) }}">
                        مکمل کلام پڑھیں ←
                    </a>
                </article>
            @empty
                <div class="empty-panel">
                    <h3>اس کتاب میں فی الحال کوئی شائع شدہ کلام دستیاب نہیں۔</h3>
                </div>
            @endforelse
        </div>

        <div class="pagination">{{ $poetries->links() }}</div>
    </section>

</div>

@endsection