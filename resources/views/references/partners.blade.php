@extends('layouts.app')

@section('title', $heading . ' — BECS')

@section('styles')
    @include('references._styles')
    <style>
        .partners-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 1.25rem; }

        .partner-card { position: relative; display: flex; flex-direction: column; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 12px; overflow: hidden; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.03); transition: var(--transition-slow); }
        a.partner-card:hover, .partner-card:hover { border-color: var(--color-border-teal); transform: translateY(-4px); box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08); }

        .partner-logo { display: flex; align-items: center; justify-content: center; aspect-ratio: 3 / 2; padding: 1.5rem; background: linear-gradient(180deg, #fff 0%, var(--color-surface-2) 100%); border-bottom: 1px solid var(--color-border); }
        .partner-logo img { max-width: 100%; max-height: 100%; object-fit: contain; filter: grayscale(1) contrast(0.95); opacity: 0.8; transition: var(--transition-slow); }
        .partner-card:hover .partner-logo img { filter: none; opacity: 1; transform: scale(1.04); }

        .partner-monogram { width: 64px; height: 64px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-family: var(--font-heading); font-size: 1.35rem; font-weight: 800; letter-spacing: 0.02em; color: var(--color-teal-dark); background: var(--color-teal-glow); border: 1px solid var(--color-border-teal); transition: var(--transition-slow); }
        .partner-card:hover .partner-monogram { background: var(--color-teal); color: #fff; border-color: var(--color-teal); }

        .partner-name { padding: 0.95rem 1rem 1.05rem; text-align: center; font-size: 0.86rem; font-weight: 600; line-height: 1.4; color: var(--color-text-primary); flex-grow: 1; display: flex; align-items: center; justify-content: center; gap: 0.4rem; }
        .partner-name i { font-size: 0.62rem; color: var(--color-teal); opacity: 0; transition: var(--transition); }
        a.partner-card:hover .partner-name i { opacity: 1; }

        .partners-count { margin: -1.5rem 0 1.75rem; font-size: 0.78rem; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: var(--color-text-muted); }

        @media (max-width: 1200px) { .partners-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        @media (max-width: 900px)  { .partners-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; } }
        @media (max-width: 768px) {
            .partners-count { margin: -0.75rem 0 1.25rem; }
            .partners-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.75rem; }
            .partner-logo { padding: 1rem; }
            .partner-monogram { width: 52px; height: 52px; font-size: 1.1rem; border-radius: 13px; }
            .partner-name { font-size: 0.8rem; padding: 0.8rem 0.6rem 0.9rem; }
            .partner-card:hover { transform: none; }
        }
    </style>
@endsection

@section('content')
    <header class="page-header">
        <div class="container page-header-content">
            <div class="section-tag">References</div>
            <h1>{!! $title !!}</h1>
            <p>{{ $intro }}</p>
        </div>
    </header>

    <section class="refs">
        <div class="container">
            @include('references._tabs')

            @if($partners->isEmpty())
                <div class="refs-empty reveal">
                    <i class="fas fa-building"></i>
                    <h2>Coming soon</h2>
                    <p>This list is being prepared.</p>
                </div>
            @else
                <p class="partners-count">{{ $partners->count() }} {{ \Illuminate\Support\Str::plural($noun, $partners->count()) }}</p>
                <div class="partners-grid reveal reveal-delay-1">
                    @foreach($partners as $partner)
                        @php $tag = $partner->website_url ? 'a' : 'div'; @endphp
                        <{{ $tag }} class="partner-card"
                            @if($partner->website_url) href="{{ $partner->website_url }}" target="_blank" rel="noopener" @endif>
                            <div class="partner-logo">
                                @if($partner->logo_url)
                                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }} logo" loading="lazy" decoding="async">
                                @else
                                    <span class="partner-monogram" aria-hidden="true">{{ $partner->initials }}</span>
                                @endif
                            </div>
                            <div class="partner-name">
                                {{ $partner->name }}
                                @if($partner->website_url)<i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>@endif
                            </div>
                        </{{ $tag }}>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-cta-block">
        <div class="container section-cta-content">
            <div class="section-tag" style="justify-content:center;">Work With Us</div>
            <h2>Planning Your<br><span>Next Project?</span></h2>
            <p>Talk to our team about design, management, and execution for your next build.</p>
            <a href="{{ url('/contact') }}" class="btn-primary">Get in Touch</a>
        </div>
    </section>
@endsection
