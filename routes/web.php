<?php

use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

// Home — featured projects + first 3 services
Route::get('/', function () {
    $services         = Service::orderBy('order')->take(3)->get();
    $featuredProjects = Project::with('category')
        ->where('is_featured', true)
        ->latest()
        ->take(3)
        ->get();

    return view('home', compact('services', 'featuredProjects'));
});

// About
Route::get('/about', function () {
    return view('about');
});

// Services — all services ordered
Route::get('/services', function () {
    $services = Service::orderBy('order')->get();
    return view('services', compact('services'));
});

// Projects — all valid projects with category
Route::get('/projects', function () {
    $projects   = Project::with('category')
        ->whereNotNull('description')
        ->where('description', '!=', '')
        ->orderBy('is_featured', 'desc')
        ->orderBy('created_at', 'desc')
        ->get();
    $categories = \App\Models\ProjectCategory::orderBy('name')->get();

    return view('projects', compact('projects', 'categories'));
});

// Project detail — by slug
Route::get('/projects/{slug}', function ($slug) {
    $project = Project::with(['category', 'images'])
        ->where('slug', $slug)
        ->firstOrFail();

    return view('project-detail', compact('project'));
});

// Gallery — published images in the order set in the admin panel
Route::get('/gallery', function () {
    $items = \App\Models\GalleryItem::published()->ordered()->get();

    return view('gallery', compact('items'));
});

// References — clients, consultants, qualifications
Route::redirect('/references', '/references/clients');

Route::get('/references/{type}', function (string $type) {
    $pages = [
        'clients' => [
            'type'  => 'client',
            'noun'  => 'client',
            'title' => 'Trusted by<br><span>Our Clients.</span>',
            'intro' => 'Owners, developers, and businesses we have designed, managed, and built for.',
        ],
        'consultants' => [
            'type'  => 'consultant',
            'noun'  => 'consultant',
            'title' => 'Working with<br><span>Our Consultants.</span>',
            'intro' => 'Architects and engineering firms we have collaborated with on site.',
        ],
    ];
    abort_unless(isset($pages[$type]), 404);

    $page     = $pages[$type];
    $partners = \App\Models\Partner::published()->where('type', $page['type'])->ordered()->get();

    return view('references.partners', [
        'partners' => $partners,
        'heading'  => ucfirst($type),
        'title'    => $page['title'],
        'intro'    => $page['intro'],
        'noun'     => $page['noun'],
    ]);
})->whereIn('type', ['clients', 'consultants']);

Route::get('/references/qualifications', function () {
    $qualifications = \App\Models\Qualification::published()->ordered()->get();

    return view('references.qualifications', compact('qualifications'));
});

// References — clients, consultants, qualifications
Route::redirect('/references', '/references/clients');

Route::get('/references/{type}', function (string $type) {
    $pages = [
        'clients' => [
            'type'  => 'client',
            'noun'  => 'client',
            'title' => 'Trusted by<br><span>Our Clients.</span>',
            'intro' => 'Owners, developers, and businesses we have designed, managed, and built for.',
        ],
        'consultants' => [
            'type'  => 'consultant',
            'noun'  => 'consultant',
            'title' => 'Working with<br><span>Our Consultants.</span>',
            'intro' => 'Architects and engineering firms we have collaborated with on site.',
        ],
    ];
    abort_unless(isset($pages[$type]), 404);

    $page     = $pages[$type];
    $partners = \App\Models\Partner::published()->where('type', $page['type'])->ordered()->get();

    return view('references.partners', [
        'partners' => $partners,
        'heading'  => ucfirst($type),
        'title'    => $page['title'],
        'intro'    => $page['intro'],
        'noun'     => $page['noun'],
    ]);
})->whereIn('type', ['clients', 'consultants']);

Route::get('/references/qualifications', function () {
    $qualifications = \App\Models\Qualification::published()->ordered()->get();

    return view('references.qualifications', compact('qualifications'));
});

// Contact
Route::get('/contact', function () {
    return view('contact');
});

use App\Http\Controllers\ContactController;
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


