<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BECS - Bureau of Engineering & Contracting Services. Delivering world-class engineering, BIM-driven construction, GIS solutions, and finishing works across Lebanon and the region.">
    <meta name="keywords" content="engineering, contracting, BIM, GIS, construction, Lebanon, BECS">
    <meta property="og:title" content="BECS — Bureau of Engineering & Contracting Services">
    <meta property="og:description" content="From Vision to Reality — Delivering World-Class Engineering Solutions.">
    <title>@yield('title', 'BECS — Bureau of Engineering & Contracting Services')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}?v=2">
    <meta name="theme-color" content="#327674">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    
    @yield('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar" id="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="nav-logo" id="nav-logo-link">
                <img src="{{ asset('assets/becs-logo.png') }}" alt="BECS - Bureau of Engineering & Contracting Services">
            </a>
            <ul class="nav-menu">
                <li><a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}" id="nav-home">Home</a></li>
                <li><a href="{{ url('/about') }}" class="nav-link {{ Request::is('about') ? 'active' : '' }}" id="nav-about">About</a></li>
                <li><a href="{{ url('/services') }}" class="nav-link {{ Request::is('services') ? 'active' : '' }}" id="nav-services">Services</a></li>
                <li><a href="{{ url('/projects') }}" class="nav-link {{ Request::is('projects') ? 'active' : '' }}" id="nav-projects">Projects</a></li>
                <li class="nav-dropdown">
                    <a href="{{ url('/references/clients') }}" class="nav-link {{ Request::is('references*') ? 'active' : '' }}" id="nav-references" aria-haspopup="true">References <i class="fas fa-chevron-down"></i></a>
                    <div class="nav-dropdown-menu" role="menu">
                        <a href="{{ url('/references/clients') }}" role="menuitem" class="{{ Request::is('references/clients') ? 'active' : '' }}">Clients</a>
                        <a href="{{ url('/references/consultants') }}" role="menuitem" class="{{ Request::is('references/consultants') ? 'active' : '' }}">Consultants</a>
                        <a href="{{ url('/references/qualifications') }}" role="menuitem" class="{{ Request::is('references/qualifications') ? 'active' : '' }}">Qualifications</a>
                    </div>
                </li>
                <li><a href="{{ url('/gallery') }}" class="nav-link {{ Request::is('gallery') ? 'active' : '' }}" id="nav-gallery">Gallery</a></li>
                <li><a href="{{ url('/contact') }}" class="nav-link {{ Request::is('contact') ? 'active' : '' }}" id="nav-contact">Contact</a></li>
            </ul>
            <a href="{{ url('/contact') }}" class="nav-cta" id="nav-cta-btn">
                <i class="fas fa-arrow-right" style="font-size:0.7rem;"></i>
                Get in Touch
            </a>
            <button class="nav-hamburger" id="hamburger" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- MOBILE NAV -->
    @php
        $mnavLabel = match (true) {
            Request::is('about')      => 'About Us',
            Request::is('services')   => 'Services',
            Request::is('projects')   => 'Projects',
            Request::is('projects/*') => 'Projects / ' . (isset($project) ? $project->title : 'Detail'),
            Request::is('references/*') => 'References / ' . ucfirst(Request::segment(2)),
            Request::is('gallery')    => 'Gallery',
            Request::is('contact')    => 'Contact',
            default                   => 'Home',
        };
    @endphp
    <div class="nav-mobile" id="mobile-nav" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="mnav-top">
            <a href="{{ url('/') }}" class="mnav-logo"><img src="{{ asset('assets/becs-logo.png') }}" alt="BECS"></a>
            <div class="mnav-current">
                <span class="mnav-current-label">{{ $mnavLabel }}</span>
                <button class="nav-mobile-close" id="mobile-close" aria-label="Close menu"><i class="fas fa-times"></i></button>
            </div>
        </div>

        <ul class="mnav-list">
            <li class="mnav-item">
                <a href="{{ url('/') }}" class="mnav-row {{ Request::is('/') ? 'active' : '' }}" id="mnav-home">Home</a>
            </li>

            <li class="mnav-item {{ Request::is('about') ? 'open' : '' }}">
                <button type="button" class="mnav-row mnav-toggle {{ Request::is('about') ? 'active' : '' }}" aria-expanded="{{ Request::is('about') ? 'true' : 'false' }}" id="mnav-about">
                    About Us <i class="fas fa-chevron-down"></i>
                </button>
                <div class="mnav-sub">
                    <a href="{{ url('/about') }}">Overview</a>
                    <a href="{{ url('/about') }}#profile">Our Profile</a>
                    <a href="{{ url('/about') }}#values">Our Values</a>
                </div>
            </li>

            <li class="mnav-item {{ Request::is('services') ? 'open' : '' }}">
                <button type="button" class="mnav-row mnav-toggle {{ Request::is('services') ? 'active' : '' }}" aria-expanded="{{ Request::is('services') ? 'true' : 'false' }}" id="mnav-services">
                    Services <i class="fas fa-chevron-down"></i>
                </button>
                <div class="mnav-sub">
                    <a href="{{ url('/services') }}">All Services</a>
                    @foreach($navServices ?? [] as $navService)
                        <a href="{{ url('/services') }}#{{ $navService->slug }}">{{ $navService->title }}</a>
                    @endforeach
                </div>
            </li>

            <li class="mnav-item {{ Request::is('projects*') ? 'open' : '' }}">
                <button type="button" class="mnav-row mnav-toggle {{ Request::is('projects*') ? 'active' : '' }}" aria-expanded="{{ Request::is('projects*') ? 'true' : 'false' }}" id="mnav-projects">
                    Projects <i class="fas fa-chevron-down"></i>
                </button>
                <div class="mnav-sub">
                    <a href="{{ url('/projects') }}">All Projects</a>
                    @foreach($navCategories ?? [] as $navCat)
                        <a href="{{ url('/projects') }}?category={{ $navCat->slug }}">{{ $navCat->name }}</a>
                    @endforeach
                </div>
            </li>

            <li class="mnav-item {{ Request::is('references*') ? 'open' : '' }}">
                <button type="button" class="mnav-row mnav-toggle {{ Request::is('references*') ? 'active' : '' }}" aria-expanded="{{ Request::is('references*') ? 'true' : 'false' }}" id="mnav-references">
                    References <i class="fas fa-chevron-down"></i>
                </button>
                <div class="mnav-sub">
                    <a href="{{ url('/references/clients') }}">Clients</a>
                    <a href="{{ url('/references/consultants') }}">Consultants</a>
                    <a href="{{ url('/references/qualifications') }}">Qualifications</a>
                </div>
            </li>

            <li class="mnav-item">
                <a href="{{ url('/gallery') }}" class="mnav-row {{ Request::is('gallery') ? 'active' : '' }}" id="mnav-gallery">Gallery</a>
            </li>

            <li class="mnav-item">
                <a href="{{ url('/contact') }}" class="mnav-row {{ Request::is('contact') ? 'active' : '' }}" id="mnav-contact">Contact</a>
            </li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    @yield('content')

    <!-- FOOTER -->
    <footer class="footer" id="footer">
        <div class="container">
            <div class="footer-grid" id="footer-grid">
                <div class="footer-brand" id="footer-brand">
                    <img src="{{ asset('assets/becs-logo.png') }}" alt="BECS Logo" id="footer-logo">
                    <p>Bureau of Engineering & Contracting Services — delivering world-class engineering and construction solutions since 2009.</p>
                </div>

                <div class="footer-col" id="footer-nav-col">
                    <h4>Navigation</h4>
                    <div class="footer-links">
                        <a href="{{ url('/') }}" id="flink-home">Home</a>
                        <a href="{{ url('/about') }}" id="flink-about">About Us</a>
                        <a href="{{ url('/services') }}" id="flink-services">Services</a>
                        <a href="{{ url('/projects') }}" id="flink-projects">Projects</a>
                        <a href="{{ url('/references/clients') }}" id="flink-references">References</a>
                        <a href="{{ url('/gallery') }}" id="flink-gallery">Gallery</a>
                        <a href="{{ url('/contact') }}" id="flink-contact">Contact</a>
                    </div>
                </div>

                <div class="footer-col" id="footer-contact-col">
                    <h4>Contact</h4>
                    <div class="footer-contact-item" id="footer-addr">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Abidjan<br>Côte d'Ivoire</span>
                    </div>
                    <div class="footer-contact-item" id="footer-phone-info">
                        <i class="fas fa-phone"></i>
                        <span>+225 77 58 59 58</span>
                    </div>
                    <div class="footer-contact-item" id="footer-email-info">
                        <i class="fas fa-envelope"></i>
                        <span>info@becs.com.lb</span>
                    </div>
                </div>
            </div>

            <div class="footer-bottom" id="footer-bottom">
                <p>© 2026 <a href="{{ url('/') }}">BECS</a> — Bureau of Engineering & Contracting Services. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT -->
    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        });

        // Mobile nav
        document.getElementById('hamburger').addEventListener('click', () => {
            document.getElementById('mobile-nav').classList.add('open');
            document.body.style.overflow = 'hidden';
        });
        const closeMobileNav = () => {
            document.getElementById('mobile-nav').classList.remove('open');
            document.body.style.overflow = '';
        };
        document.getElementById('mobile-close').addEventListener('click', closeMobileNav);
        document.querySelectorAll('#mobile-nav a').forEach(a => a.addEventListener('click', closeMobileNav));
        document.querySelectorAll('#mobile-nav .mnav-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.closest('.mnav-item');
                const isOpen = item.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        });

        // Scroll reveal
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0, rootMargin: '0px 0px -50px 0px' });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                const target = document.querySelector(href);
                if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>
