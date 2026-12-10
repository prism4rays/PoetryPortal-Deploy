<aside class="global-search-sidebar" id="selection" aria-label="ہمہ وقت تفصیلی تلاش">
    <div class="global-search-heading">
        <span class="section-kicker">ہر صفحے پر دستیاب</span>
        <h2>تفصیلی تلاش</h2>
        <p>شاعر، کتاب، صنف یا کسی شعر کے الفاظ سے پورے ذخیرے میں تلاش کریں۔</p>
    </div>

    <form method="GET" action="{{ route('home') }}" class="global-search-form" role="search">
        <div class="global-search-primary">
            <label for="global-q">شاعری میں تلاش</label>
            <input type="search" id="global-q" name="q" value="{{ request('q') }}"
                   placeholder="شعر، مصرع، عنوان یا لفظ..." autocomplete="off">
        </div>

        <div class="global-search-field">
            <label for="global-poet-q">شاعر کا نام</label>
            <input type="search" id="global-poet-q" name="poet_q" value="{{ request('poet_q') }}"
                   placeholder="پورا یا جزوی نام لکھیں..." autocomplete="off">
        </div>

        <div class="global-search-field">
            <label for="global-poet-id">شاعر منتخب کریں</label>
            <select id="global-poet-id" name="poet_id">
                <option value="">تمام شعرا</option>
                @foreach ($sidebarPoets as $sidebarPoet)
                    <option value="{{ $sidebarPoet->id }}"
                        @selected((string) $sidebarSelectedPoetId === (string) $sidebarPoet->id)>
                        {{ $sidebarPoet->name_urdu }}@if($sidebarPoet->name_english) — {{ $sidebarPoet->name_english }}@endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="global-search-field">
            <label for="global-book-id">کتاب / شعری مجموعہ</label>
            <select id="global-book-id" name="book_id"
                @disabled(!$sidebarSelectedPoetId)>
                <option value="">شاعر کا تمام کلام</option>
                @foreach ($sidebarBooks as $sidebarBook)
                    <option value="{{ $sidebarBook->id }}"
                        data-poet-id="{{ $sidebarBook->poet_id }}"
                        @selected((string) $sidebarSelectedBookId === (string) $sidebarBook->id)>
                        {{ $sidebarBook->title_urdu }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="global-search-field">
            <label for="global-type">صنفِ سخن</label>
            <select id="global-type" name="type">
                <option value="">تمام اصناف</option>
                @php
                    $sidebarTypeLabels = [
                        'ghazal' => 'غزل', 'nazam' => 'نظم', 'sher' => 'شعر',
                        'rubai' => 'رباعی', 'qata' => 'قطعہ', 'hamd' => 'حمد',
                        'naat' => 'نعت', 'marsiya' => 'مرثیہ', 'other' => 'دیگر',
                    ];
                @endphp
                @foreach ($sidebarTypes as $sidebarType)
                    <option value="{{ $sidebarType }}" @selected(request('type') === $sidebarType)>
                        {{ $sidebarTypeLabels[$sidebarType] ?? $sidebarType }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="global-search-actions">
            <button type="submit" class="primary-button">تلاش کریں ←</button>
            <button type="submit" name="search_mode" value="poets" class="secondary-search-button">
                صرف شعرا تلاش کریں
            </button>
            <a href="{{ route('home') }}" class="reset-link">تمام انتخاب ختم کریں</a>
        </div>
    </form>

    <div class="global-search-tip">
        <strong>مطالعے کے دوران بھی تلاش جاری رکھیں</strong>
        <p>نتائج کھولنے کے لیے تلاش کا بٹن دبائیں۔ موجودہ صفحہ اور منتخب شاعر/کتاب خودکار طور پر تلاش میں شامل رہیں گے۔</p>
    </div>
</aside>
