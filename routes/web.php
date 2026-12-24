<?php

use Illuminate\Support\Facades\Route;

$pages = [
    'about-us',
    'automobile',
    'banking',
    'contact',
    'energy-chem',
    'fleet-management',
    'fmcg',
    'for-businesses',
    'for-individuals',
    'fuel-management',
    'industry',
    'insurance',
    'logistics',
    'media',
    'oil-gas',
    'our-history',
    'our-team',
    'pharma',
    'shop',
    'solutions',
    'telecom',
    'textile',
    'vehicle-tracking',
    'vehicle-video-surveillance',
];

Route::view('/', 'pages.index')->name('home');
Route::redirect('/index.html', '/', 301);

foreach ($pages as $page) {
    Route::view("/{$page}", "pages.{$page}")->name($page);
    Route::redirect("/{$page}.html", "/{$page}", 301);
}

Route::get('/api/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'ecw-track-api',
        'timestamp' => now()->toIso8601String(),
    ])->header('Cache-Control', 'no-store');
})->name('api.health');
