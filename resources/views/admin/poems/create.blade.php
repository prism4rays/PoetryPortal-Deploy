@extends('layouts.admin')

@section('content')
<div class="content-width py-8" dir="rtl">
    <div class="max-w-4xl mx-auto bg-white p-6 sm:p-10 rounded-xl shadow-md border border-gray-200">

        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">نیا شعر / نظم شامل کریں</h1>
                <p class="text-sm text-gray-500">Add a new poem, ghazal, or nazm with granular stanza and misra layouts.</p>
            </div>
            <a href="{{ route('admin.poems.index') }}" class="text-sm text-indigo-600 hover:underline">← تمام اشعار دیکھیں</a>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-r-4 border-red-500 text-red-700 text-sm">
                <p class="font-bold">برائے مہربانی درج ذیل غلطیوں کو درست کریں:</p>
                <ul class="list-disc list-inside mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.poems.store') }}" method="POST" id="poemForm">
            @csrf

            <!-- Poem Metadata -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">عنوان (Title)</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="poet_id" class="block text-sm font-medium text-gray-700 mb-1">شاعر (Poet)</label>
                    <select name="poet_id" id="poet_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">-- شاعر منتخب کریں --</option>
                        {{-- Example static options: loop through $poets in production --}}
                        <option value="1">علامہ اقبال</option>
                        <option value="2">مرزا غالب</option>
                        <option value="3">فیض احمد فیض</option>
                    </select>
                </div>
            </div>

            <hr class="my-6 border-gray-200">

            <!-- Dynamic Stanzas & Misras Container -->
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800">اشعار اور بند (Stanzas & Misras)</h2>
                <button type="button" id="addStanzaBtn"
                        class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
                    + نیا بند / شعر شامل کریں
                </button>
            </div>

            <div id="stanzasWrapper" class="space-y-6">
                <!-- Initial Stanza Template (Stanza 1) -->
                <div class="stanza-card p-5 bg-gray-50 border border-gray-300 rounded-xl relative">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-bold text-gray-700 stanza-number">بند / شعر #1</span>
                        <button type="button" class="text-red-500 hover:text-red-700 text-sm remove-stanza-btn" style="display: none;">بند حذف کریں</button>
                    </div>

                    <div class="lines-wrapper space-y-3">
                        <!-- Misra 1 -->
                        <div class="flex items-center gap-2 line-row">
                            <input type="text" name="stanzas[0][]" placeholder="پہلا مصرع (Misra 1)" required
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:outline-none text-right font-serif">
                            <select name="align[0][0]" class="px-2 py-2 border border-gray-300 rounded-md text-xs text-gray-600">
                                <option value="right">دائیں (Right)</option>
                                <option value="center">درمیان (Center)</option>
                                <option value="justified">برابر (Justified)</option>
                            </select>
                            <button type="button" class="text-red-400 hover:text-red-600 px-2 remove-line-btn">×</button>
                        </div>
                        <!-- Misra 2 -->
                        <div class="flex items-center gap-2 line-row">
                            <input type="text" name="stanzas[0][]" placeholder="دوسرا مصرع (Misra 2)" required
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:outline-none text-right font-serif">
                            <select name="align[0][1]" class="px-2 py-2 border border-gray-300 rounded-md text-xs text-gray-600">
                                <option value="right">دائیں (Right)</option>
                                <option value="center">درمیان (Center)</option>
                                <option value="justified">برابر (Justified)</option>
                            </select>
                            <button type="button" class="text-red-400 hover:text-red-600 px-2 remove-line-btn">×</button>
                        </div>
                    </div>

                    <button type="button" class="mt-3 text-xs text-indigo-600 hover:text-indigo-800 font-medium add-line-btn">
                        + مزید مصرعہ شامل کریں
                    </button>
                </div>
            </div>

            <!-- Submit Action -->
            <div class="mt-8 pt-4 border-t border-gray-200 flex justify-end">
                <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow">
                    شعر محفوظ کریں (Save Poem)
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Dynamic Script for Adding/Removing Stanzas and Lines -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    let stanzasWrapper = document.getElementById('stanzasWrapper');
    let addStanzaBtn = document.getElementById('addStanzaBtn');

    // Update indexes and numbering when elements change
    function updateIndexes() {
        let stanzaCards = stanzasWrapper.querySelectorAll('.stanza-card');
        stanzaCards.forEach((card, sIndex) => {
            card.querySelector('.stanza-number').textContent = `بند / شعر #${sIndex + 1}`;

            // Show/hide remove stanza button if more than 1 stanza exists
            let removeStanzaBtn = card.querySelector('.remove-stanza-btn');
            if (stanzaCards.length > 1) {
                removeStanzaBtn.style.display = 'block';
            } else {
                removeStanzaBtn.style.display = 'none';
            }

            // Update input names for stanzas and alignment
            let lineRows = card.querySelectorAll('.line-row');
            lineRows.forEach((row, lIndex) => {
                let input = row.querySelector('input[type="text"]');
                let select = row.querySelector('select');
                input.name = `stanzas[${sIndex}][]`;
                select.name = `align[${sIndex}][${lIndex}]`;
            });
        });
    }

    // Add Stanza
    addStanzaBtn.addEventListener('click', function () {
        let sCount = stanzasWrapper.querySelectorAll('.stanza-card').length;
        let newStanzaHTML = `
            <div class="stanza-card p-5 bg-gray-50 border border-gray-300 rounded-xl relative">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm font-bold text-gray-700 stanza-number">بند / شعر #${sCount + 1}</span>
                    <button type="button" class="text-red-500 hover:text-red-700 text-sm remove-stanza-btn">بند حذف کریں</button>
                </div>

                <div class="lines-wrapper space-y-3">
                    <div class="flex items-center gap-2 line-row">
                        <input type="text" name="stanzas[${sCount}][]" placeholder="پہلا مصرع" required
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:outline-none text-right font-serif">
                        <select name="align[${sCount}][0]" class="px-2 py-2 border border-gray-300 rounded-md text-xs text-gray-600">
                            <option value="right">دائیں (Right)</option>
                            <option value="center">درمیان (Center)</option>
                            <option value="justified">برابر (Justified)</option>
                        </select>
                        <button type="button" class="text-red-400 hover:text-red-600 px-2 remove-line-btn">×</button>
                    </div>
                    <div class="flex items-center gap-2 line-row">
                        <input type="text" name="stanzas[${sCount}][]" placeholder="دوسرا مصرع" required
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:outline-none text-right font-serif">
                        <select name="align[${sCount}][1]" class="px-2 py-2 border border-gray-300 rounded-md text-xs text-gray-600">
                            <option value="right">دائیں (Right)</option>
                            <option value="center">درمیان (Center)</option>
                            <option value="justified">برابر (Justified)</option>
                        </select>
                        <button type="button" class="text-red-400 hover:text-red-600 px-2 remove-line-btn">×</button>
                    </div>
                </div>

                <button type="button" class="mt-3 text-xs text-indigo-600 hover:text-indigo-800 font-medium add-line-btn">
                    + مزید مصرعہ شامل کریں
                </button>
            </div>
        `;
        stanzasWrapper.insertAdjacentHTML('beforeend', newStanzaHTML);
        updateIndexes();
    });

    // Event Delegation for dynamic additions/removals
    stanzasWrapper.addEventListener('click', function (e) {
        // Add Line to specific Stanza
        if (e.target.classList.contains('add-line-btn')) {
            let stanzaCard = e.target.closest('.stanza-card');
            let linesWrapper = stanzaCard.querySelector('.lines-wrapper');
            let lCount = linesWrapper.querySelectorAll('.line-row').length;

            let newLineHTML = `
                <div class="flex items-center gap-2 line-row">
                    <input type="text" placeholder="مصرعہ" required
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:outline-none text-right font-serif">
                    <select class="px-2 py-2 border border-gray-300 rounded-md text-xs text-gray-600">
                        <option value="right">دائیں (Right)</option>
                        <option value="center">درمیان (Center)</option>
                        <option value="justified">برابر (Justified)</option>
                    </select>
                    <button type="button" class="text-red-400 hover:text-red-600 px-2 remove-line-btn">×</button>
                </div>
            `;
            linesWrapper.insertAdjacentHTML('beforeend', newLineHTML);
            updateIndexes();
        }

        // Remove Line
        if (e.target.classList.contains('remove-line-btn')) {
            let lineRow = e.target.closest('.line-row');
            let linesWrapper = lineRow.closest('.lines-wrapper');
            if (linesWrapper.querySelectorAll('.line-row').length > 1) {
                lineRow.remove();
                updateIndexes();
            } else {
                alert('ہر بند میں کم از کم ایک مصرعہ ہونا ضروری ہے۔');
            }
        }

        // Remove Stanza
        if (e.target.classList.contains('remove-stanza-btn')) {
            let stanzaCard = e.target.closest('.stanza-card');
            stanzaCard.remove();
            updateIndexes();
        }
    });

    updateIndexes();
});
</script>
@endsection