@extends('layouts.app')

@section('title', 'Qualifications — BECS')

@section('styles')
    @include('references._styles')
    <style>
        .quals-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; }

        .qual-card { position: relative; display: flex; gap: 1.35rem; padding: 1.75rem; background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 14px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.03); transition: var(--transition-slow); overflow: hidden; }
        .qual-card::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: linear-gradient(180deg, var(--color-teal-light), var(--color-teal-dark)); opacity: 0; transition: var(--transition); }
        .qual-card:hover { border-color: var(--color-border-teal); transform: translateY(-3px); box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07); }
        .qual-card:hover::before { opacity: 1; }

        .qual-icon { flex-shrink: 0; width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--color-teal); background: var(--color-teal-glow); border: 1px solid var(--color-border-teal); transition: var(--transition); }
        .qual-card:hover .qual-icon { background: var(--color-teal); color: #fff; border-color: var(--color-teal); }

        .qual-body { min-width: 0; flex: 1; display: flex; flex-direction: column; }
        .qual-issuer { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: var(--color-teal-light); margin-bottom: 0.35rem; }
        .qual-title { font-family: var(--font-heading); font-size: 1.15rem; font-weight: 700; line-height: 1.35; color: var(--color-text-primary); margin-bottom: 0.5rem; }
        .qual-text { font-size: 0.9rem; line-height: 1.65; color: var(--color-text-secondary); }

        .qual-doc { align-self: flex-start; margin-top: 1.1rem; display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.95rem; border: 1px solid var(--color-border); border-radius: 100px; background: transparent; font-family: var(--font-body); font-size: 0.78rem; font-weight: 600; color: var(--color-text-secondary); cursor: pointer; transition: var(--transition); }
        .qual-doc:hover { border-color: var(--color-teal); color: var(--color-teal); background: var(--color-teal-glow); }

        /* Certificate viewer */
        .doc-viewer { position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 4.5rem 1.25rem 1.5rem; background: rgba(8, 12, 16, 0.94); opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; }
        .doc-viewer.open { opacity: 1; visibility: visible; }
        .doc-viewer img { max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 6px; background: #fff; box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5); }
        .doc-viewer-close { position: absolute; top: 1rem; right: 1.25rem; width: 44px; height: 44px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.08); color: #fff; font-size: 0.95rem; cursor: pointer; transition: var(--transition); }
        .doc-viewer-close:hover { background: var(--color-teal); border-color: var(--color-teal); }
        .doc-viewer-title { position: absolute; top: 1.6rem; left: 1.5rem; right: 5rem; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        @media (max-width: 900px) { .quals-grid { grid-template-columns: minmax(0, 1fr); gap: 1rem; } }
        @media (max-width: 768px) {
            .qual-card { padding: 1.35rem; gap: 1rem; }
            .qual-icon { width: 46px; height: 46px; font-size: 1.05rem; border-radius: 12px; }
            .qual-title { font-size: 1.05rem; }
            .qual-card:hover { transform: none; }
        }
    </style>
@endsection

@section('content')
    <header class="page-header">
        <div class="container page-header-content">
            <div class="section-tag">References</div>
            <h1>Registered &amp;<br><span>Qualified.</span></h1>
            <p>The registrations, memberships, and classifications under which BECS operates.</p>
        </div>
    </header>

    <section class="refs">
        <div class="container">
            @include('references._tabs')

            @if($qualifications->isEmpty())
                <div class="refs-empty reveal">
                    <i class="fas fa-award"></i>
                    <h2>Coming soon</h2>
                    <p>Our qualifications are being added.</p>
                </div>
            @else
                <div class="quals-grid reveal reveal-delay-1">
                    @foreach($qualifications as $q)
                        <article class="qual-card">
                            <div class="qual-icon" aria-hidden="true"><i class="{{ $q->icon ?: 'fas fa-certificate' }}"></i></div>
                            <div class="qual-body">
                                @if($q->issuer)<div class="qual-issuer">{{ $q->issuer }}</div>@endif
                                <h2 class="qual-title">{{ $q->title }}</h2>
                                @if($q->description)<div class="qual-text">{!! nl2br(e($q->description)) !!}</div>@endif
                                @if($q->document_url)
                                    <button type="button" class="qual-doc" data-doc="{{ $q->document_url }}" data-title="{{ $q->title }}">
                                        <i class="fas fa-file-image"></i> View certificate
                                    </button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="doc-viewer" id="doc-viewer" role="dialog" aria-modal="true" aria-label="Certificate" aria-hidden="true">
        <div class="doc-viewer-title" id="doc-title"></div>
        <button type="button" class="doc-viewer-close" id="doc-close" aria-label="Close"><i class="fas fa-times"></i></button>
        <img id="doc-img" alt="">
    </div>

    <section class="section-cta-block">
        <div class="container section-cta-content">
            <div class="section-tag" style="justify-content:center;">Work With Us</div>
            <h2>Planning Your<br><span>Next Project?</span></h2>
            <p>Talk to our team about design, management, and execution for your next build.</p>
            <a href="{{ url('/contact') }}" class="btn-primary">Get in Touch</a>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
    (() => {
        const viewer = document.getElementById('doc-viewer');
        const img = document.getElementById('doc-img');
        let opener = null;
        const close = () => {
            viewer.classList.remove('open');
            viewer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (opener) opener.focus();
        };
        document.querySelectorAll('.qual-doc').forEach(btn => btn.addEventListener('click', () => {
            opener = btn;
            img.src = btn.dataset.doc;
            img.alt = btn.dataset.title + ' certificate';
            document.getElementById('doc-title').textContent = btn.dataset.title;
            viewer.classList.add('open');
            viewer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            document.getElementById('doc-close').focus();
        }));
        document.getElementById('doc-close').addEventListener('click', close);
        viewer.addEventListener('click', e => { if (e.target === viewer) close(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && viewer.classList.contains('open')) close(); });
    })();
    </script>
@endsection
