<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'بزمِ سخن — اردو شاعری، شعرا اور شعری مجموعوں کا ڈیجیٹل ذخیرہ۔')">
    <meta name="theme-color" content="#142b3a">
    <title>@yield('title', 'بزمِ سخن | اردو شاعری کا ادبی ذخیرہ')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="poetry-site">

<header class="site-header">
    <div class="header-inner">
        <a href="{{ route('home') }}" class="brand" aria-label="بزمِ سخن — صفحۂ اول">
            <span class="brand-mark">ب</span>
            <span class="brand-copy">
                <strong>بزمِ سخن</strong>
                <small>اردو ادب کا ڈیجیٹل ذخیرہ</small>
            </span>
        </a>

        <span class="header-tagline">لفظوں کی خوشبو، خیالوں کی روشنی</span>

        <nav class="main-nav" aria-label="مرکزی نیویگیشن">
            <a href="{{ route('home') }}">صفحۂ اول</a>
            <a href="{{ route('home') }}#selection">شاعری تلاش کریں</a>
            <a href="{{ route('home') }}#poets">منتخب شعرا</a>
            <a href="{{ route('home') }}#alphabetical">تمام شعرا</a>
            <a href="{{ route('home') }}#latest">تازہ کلام</a>
            <a href="{{ route('home') }}#literary-discoveries">ادبی دریافت</a>
        </nav>
    </div>
</header>

<main class="site-layout" id="site-layout">
    @include('poetry.partials.search-sidebar')

    <div class="page-main-content">
        @yield('content')
    </div>
</main>

<footer class="site-footer">
    @hasSection('footer_stats')
        <div class="footer-stats">
            @yield('footer_stats')
        </div>
    @endif

    <div class="footer-inner content-width">
        <div class="footer-about">
            <a href="{{ route('home') }}" class="footer-brand">بزمِ سخن</a>
            <p>اردو شاعری اور ادبی ورثے کو ایک منظم ڈیجیٹل ذخیرے میں محفوظ کرنے کی کاوش۔</p>
        </div>

        <div class="footer-links">
            <h3>سائٹ میپ</h3>
            <a href="{{ route('home') }}">صفحۂ اول</a>
            <a href="{{ route('home') }}#selection">شاعری تلاش کریں</a>
            <a href="{{ route('home') }}#poets">منتخب شعرا</a>
            <a href="{{ route('home') }}#alphabetical">تمام شعرا</a>
        </div>

        <div class="footer-links">
            <h3>مطالعہ</h3>
            <a href="{{ route('home') }}#latest">تازہ کلام</a>
            <a href="{{ route('home') }}#selection">شاعر اور کتاب</a>
        </div>
    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} بزمِ سخن — جملہ حقوق محفوظ ہیں۔
    </div>
</footer>

@stack('scripts')
</body>
</html>
