@extends('layouts.app')

@section('title', 'Gallery — BECS')

@section('styles')
    <style>
        /* ===== GALLERY PAGE ===== */
        .gallery { padding: 5rem 0 7rem; background: var(--color-black); }

        /*
         * Justified rows: every photo keeps its own proportions and each row
         * has the same height. Both flex-basis and flex-grow scale with the
         * photo's ratio (--r), so stretching a row to full width keeps the
         * heights equal. The ::after filler stops the last row from stretching.
         */
        .gallery-grid { --row: 200px; --gap: 12px; display: flex; flex-wrap: wrap; gap: var(--gap); }
        .gallery-grid::after { content: ''; flex-grow: 999999; }

        .gallery-tile { --r: 1.3333; position: relative; flex: calc(var(--r) * 1000) 1 calc(var(--r) * var(--row)); aspect-ratio: var(--r); min-width: 0; padding: 0; border: 0; border-radius: 10px; overflow: hidden; background: var(--color-surface-3); cursor: zoom-in; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); transition: transform 0.45s cubic-bezier(.2,.7,.2,1), box-shadow 0.45s ease; }
        .gallery-tile img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; opacity: 0; transform: scale(1.02); transition: opacity 0.6s ease, transform 0.8s cubic-bezier(.2,.7,.2,1); }
        .gallery-tile img.is-loaded { opacity: 1; transform: none; }

        .gallery-tile::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(15, 23, 42, 0.72) 0%, rgba(15, 23, 42, 0.1) 45%, rgba(15, 23, 42, 0) 70%); opacity: 0; transition: opacity 0.35s ease; }
        .gallery-tile-info { position: absolute; left: 0; right: 0; bottom: 0; z-index: 1; display: flex; align-items: flex-end; gap: 0.75rem; padding: 1rem 1.1rem; color: #fff; text-align: left; opacity: 0; transform: translateY(8px); transition: opacity 0.35s ease, transform 0.35s ease; }
        .gallery-tile-title { font-family: var(--font-heading); font-size: 0.95rem; font-weight: 600; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .gallery-tile-icon { flex-shrink: 0; width: 34px; height: 34px; margin-left: auto; border-radius: 50%; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; }

        .gallery-tile:hover, .gallery-tile:focus-visible { transform: translateY(-4px); box-shadow: 0 22px 44px rgba(15, 23, 42, 0.14); z-index: 1; }
        .gallery-tile:focus-visible { outline: 2px solid var(--color-teal); outline-offset: 3px; }
        .gallery-tile:hover img.is-loaded, .gallery-tile:focus-visible img.is-loaded { transform: scale(1.045); }
        .gallery-tile:hover::after, .gallery-tile:focus-visible::after,
        .gallery-tile:hover .gallery-tile-info, .gallery-tile:focus-visible .gallery-tile-info { opacity: 1; transform: none; }

        @media (hover: none) {
            .gallery-tile-info { display: none; }
            .gallery-tile:hover { transform: none; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); }
            .gallery-tile:hover::after { opacity: 0; }
        }

        .gallery-empty { text-align: center; padding: 5rem 1.5rem; border: 1px dashed var(--color-border-teal); border-radius: 12px; background: var(--color-surface); color: var(--color-text-secondary); }
        .gallery-empty i { font-size: 2rem; color: var(--color-teal); margin-bottom: 1rem; }
        .gallery-empty h2 { font-family: var(--font-heading); font-size: 1.35rem; margin-bottom: 0.5rem; color: var(--color-text-primary); }

        /* ===== LIGHTBOX ===== */
        .lightbox { position: fixed; inset: 0; z-index: 2000; display: flex; flex-direction: column; background: rgba(8, 12, 16, 0.96); opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; }
        .lightbox.open { opacity: 1; visibility: visible; }
        .lightbox-top { display: flex; align-items: center; justify-content: space-between; padding: 1rem 1.25rem; color: rgba(255, 255, 255, 0.75); font-size: 0.82rem; font-weight: 600; letter-spacing: 0.05em; }
        .lightbox-stage { position: relative; flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 4.5rem; touch-action: pan-y; }
        .lightbox-stage img { max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 6px; box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5); user-select: none; -webkit-user-drag: none; transition: opacity 0.25s ease; }
        .lightbox-stage img.loading { opacity: 0; }
        .lightbox-btn { width: 44px; height: 44px; border-radius: 50%; border: 1px solid rgba(255, 255, 255, 0.18); background: rgba(255, 255, 255, 0.08); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; cursor: pointer; transition: var(--transition); }
        .lightbox-btn:hover { background: var(--color-teal); border-color: var(--color-teal); }
        .lightbox-btn:focus-visible { outline: 2px solid var(--color-teal-light); outline-offset: 2px; }
        .lightbox-prev, .lightbox-next { position: absolute; top: 50%; transform: translateY(-50%); z-index: 2; }
        .lightbox-prev { left: 1.25rem; }
        .lightbox-next { right: 1.25rem; }
        .lightbox-caption { padding: 1.1rem 1.5rem 1.6rem; text-align: center; color: #fff; min-height: 4.5rem; }
        .lightbox-caption-title { font-family: var(--font-heading); font-size: 1.05rem; font-weight: 700; }
        .lightbox-caption-text { font-size: 0.88rem; color: rgba(255, 255, 255, 0.7); max-width: 640px; margin: 0.3rem auto 0; line-height: 1.55; }
        .lightbox.single .lightbox-prev, .lightbox.single .lightbox-next { display: none; }

        @media (max-width: 1024px) {
            .gallery-grid { --row: 170px; --gap: 10px; }
        }
        @media (max-width: 768px) {
            .gallery { padding: 2.5rem 0 4.5rem; }
            .gallery-grid { --row: 100px; --gap: 6px; }
            .gallery-tile { border-radius: 6px; }
            .lightbox-stage { padding: 0 0.75rem; }
            .lightbox-prev, .lightbox-next { top: auto; bottom: -3.6rem; transform: none; }
            .lightbox-prev { left: 1rem; }
            .lightbox-next { right: 1rem; }
            .lightbox-caption { padding: 1rem 4.5rem 1.4rem; }
        }
    </style>
@endsection

@section('content')
    <header class="page-header">
        <div class="container page-header-content">
            <div class="section-tag">Gallery</div>
            <h1>Our Work<br><span>in Pictures.</span></h1>
            <p>A visual record of site works, details, and finishes from our day-to-day work, beyond the featured projects.</p>
        </div>
    </header>

    <section class="gallery">
        <div class="container">
            @if($items->isEmpty())
                <div class="gallery-empty reveal">
                    <i class="fas fa-images"></i>
                    <h2>Gallery coming soon</h2>
                    <p>We're curating photos of our work. In the meantime, take a look at our <a href="{{ url('/projects') }}" style="color:var(--color-teal);font-weight:600;">projects</a>.</p>
                </div>
            @else
                <div class="gallery-grid" id="gallery-grid">
                    @foreach($items as $i => $item)
                        <button type="button"
                                class="gallery-tile"
                                style="--r: {{ $item->ratio }}"
                                data-src="{{ $item->image_url }}"
                                data-title="{{ $item->title }}"
                                data-caption="{{ $item->caption }}"
                                data-sized="{{ $item->width ? '1' : '' }}"
                                aria-label="View {{ $item->title ?: 'photo ' . ($i + 1) }} full screen">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title ?: 'BECS work' }}" {{ $i > 7 ? 'loading=lazy' : '' }} decoding="async">
                            <span class="gallery-tile-info" aria-hidden="true">
                                @if($item->title)<span class="gallery-tile-title">{{ $item->title }}</span>@endif
                                <span class="gallery-tile-icon"><i class="fas fa-expand"></i></span>
                            </span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-cta-block" id="gallery-cta-block">
        <div class="container section-cta-content">
            <div class="section-tag" style="justify-content:center;">Collaboration</div>
            <h2>Like What<br><span>You See?</span></h2>
            <p>Tell us about your project and we'll bring the same care to it.</p>
            <a href="{{ url('/contact') }}" class="btn-primary">Get in Touch</a>
        </div>
    </section>

    <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer" aria-hidden="true">
        <div class="lightbox-top">
            <span id="lb-counter"></span>
            <button type="button" class="lightbox-btn" id="lb-close" aria-label="Close"><i class="fas fa-times"></i></button>
        </div>
        <div class="lightbox-stage" id="lb-stage">
            <button type="button" class="lightbox-btn lightbox-prev" id="lb-prev" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
            <img id="lb-img" alt="">
            <button type="button" class="lightbox-btn lightbox-next" id="lb-next" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="lightbox-caption" aria-live="polite">
            <div class="lightbox-caption-title" id="lb-title"></div>
            <div class="lightbox-caption-text" id="lb-text"></div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
    (() => {
        const tiles = [...document.querySelectorAll('.gallery-tile')];
        if (!tiles.length) return;

        // Fade photos in as they load; size any tile whose dimensions weren't stored.
        tiles.forEach(tile => {
            const img = tile.querySelector('img');
            const done = () => {
                img.classList.add('is-loaded');
                if (!tile.dataset.sized && img.naturalWidth) {
                    const r = Math.min(2.4, Math.max(0.6, img.naturalWidth / img.naturalHeight));
                    tile.style.setProperty('--r', r.toFixed(4));
                }
            };
            img.complete && img.naturalWidth ? done() : img.addEventListener('load', done, { once: true });
            img.addEventListener('error', () => img.classList.add('is-loaded'), { once: true });
        });

        // ----- Lightbox -----
        const lb = document.getElementById('lightbox');
        const img = document.getElementById('lb-img');
        const counter = document.getElementById('lb-counter');
        const titleEl = document.getElementById('lb-title');
        const textEl = document.getElementById('lb-text');
        let index = 0, lastFocus = null;

        lb.classList.toggle('single', tiles.length < 2);

        function show(i) {
            index = (i + tiles.length) % tiles.length;
            const t = tiles[index].dataset;
            img.classList.add('loading');
            img.onload = () => img.classList.remove('loading');
            img.src = t.src;
            img.alt = t.title || 'Gallery image';
            counter.textContent = tiles.length > 1 ? `${index + 1} / ${tiles.length}` : '';
            titleEl.textContent = t.title || '';
            textEl.textContent = t.caption || '';
            [index - 1, index + 1].forEach(n => { new Image().src = tiles[(n + tiles.length) % tiles.length].dataset.src; });
        }

        function open(i) {
            lastFocus = tiles[i];
            show(i);
            lb.classList.add('open');
            lb.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            document.getElementById('lb-close').focus();
        }

        function close() {
            lb.classList.remove('open');
            lb.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (lastFocus) lastFocus.focus();
        }

        tiles.forEach((t, i) => t.addEventListener('click', () => open(i)));
        document.getElementById('lb-close').addEventListener('click', close);
        document.getElementById('lb-prev').addEventListener('click', () => show(index - 1));
        document.getElementById('lb-next').addEventListener('click', () => show(index + 1));
        lb.addEventListener('click', e => { if (e.target === lb || e.target.id === 'lb-stage') close(); });

        document.addEventListener('keydown', e => {
            if (!lb.classList.contains('open')) return;
            if (e.key === 'Escape') close();
            else if (e.key === 'ArrowLeft') show(index - 1);
            else if (e.key === 'ArrowRight') show(index + 1);
            else if (e.key === 'Tab') { // keep focus inside the dialog
                const f = [...lb.querySelectorAll('button')].filter(b => b.offsetParent !== null);
                const first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });

        // Swipe left/right on touch screens
        let x0 = null, y0 = null;
        const stage = document.getElementById('lb-stage');
        stage.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
        stage.addEventListener('touchend', e => {
            if (x0 === null || tiles.length < 2) return;
            const dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) show(index + (dx < 0 ? 1 : -1));
            x0 = y0 = null;
        });
    })();
    </script>
@endsection
