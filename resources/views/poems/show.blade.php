@extends('layouts.app')

@section('content')
<div class="detail-page" dir="rtl">
    <div class="detail-container">

        <!-- Breadcrumb Navigation -->
        <nav class="detail-breadcrumb">
            <a href="{{ route('home') }}">مرکزی صفحہ</a>
            <span>/</span>
            <a href="{{ route('poets.show', $poem->poet->id) }}">{{ $poem->poet->name }}</a>
            <span>/</span>
            <span>{{ $poem->title }}</span>
        </nav>

        <!-- Poem Header -->
        <div class="detail-header">
            <h1>{{ $poem->title }}</h1>
            <p>شاعر: <a href="{{ route('poets.show', $poem->poet->id) }}">{{ $poem->poet->name }}</a></p>
            @if($poem->form_type)
                <p class="text-sm text-gray-500">صنف: <span class="capitalize">{{ $poem->form_type }}</span></p>
            @endif
        </div>

        <!-- Poem Content Container -->
        <div class="poem-content">
            @php
                // Layout mode detected by your classifier service:
                // e.g., 'justified_couplet', 'stanza_block', 'single_card', 'free_verse'
                $layoutMode = $poem->layout_mode ?? 'stanza_block';
            @endphp

            @foreach($poem->stanzas as $stanzaIndex => $stanza)

                <!-- If it's a Musaddas, Mukhammas, or multi-line band, wrap in a stanza card -->
                <div class="poetry-stanza-block {{ $layoutMode === 'justified_couplet' ? 'couplet-grid-mode' : '' }}">

                    @foreach($stanza->lines as $line)
                        @php
                            // Map alignment override from database to CSS class
                            $alignClass = match($line->alignment_override ?? 'right') {
                                'center' => 'misra-center-align',
                                'justified' => 'misra-justified',
                                default => 'misra-right-align',
                            };
                        @endphp

                        <div class="poem-misra-item {{ $alignClass }} mb-2">
                            <p class="font-serif">{{ $line->text_urdu }}</p>
                        </div>
                    @endforeach

                </div>

                <!-- Optional ornamental separator between bands for Musaddas/Mukhammas -->
                @if(in_array($layoutMode, ['stanza_block', 'mukhammas', 'musaddas']) && !$loop->last)
                    <div class="poetry-band-separator">۞</div>
                @endif

            @endforeach
        </div>

        <!-- Actions / Social sharing or navigation -->
        <div class="detail-actions">
            <a href="{{ url()->previous() }}">← واپس جائیں</a>
            <a href="#" onclick="window.print(); return false;">پرنٹ کریں / محفوظ کریں</a>
        </div>

    </div>
</div>
@endsection