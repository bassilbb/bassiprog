<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminEnquiryController;
use App\Http\Controllers\AdminPortfolioProjectController;
use App\Http\Controllers\PortfolioProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\EnsureAdmin;
use App\Models\PortfolioProject;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::view('/process', 'process')->name('process');
Route::get('/portfolio', [PortfolioProjectController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{project}', [PortfolioProjectController::class, 'show'])->name('portfolio.show');
Route::view('/insights', 'insights')->name('insights');
Route::view('/contact', 'contact')->name('contact');
Route::view('/privacy-policy', 'legal.privacy')->name('privacy');
Route::view('/terms-of-service', 'legal.terms')->name('terms');
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');
Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::get('/projects', [AdminPortfolioProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [AdminPortfolioProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [AdminPortfolioProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [AdminPortfolioProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [AdminPortfolioProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [AdminPortfolioProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
    Route::patch('/enquiries/{enquiry}', [AdminEnquiryController::class, 'update'])->name('enquiries.update');
});
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::post('/newsletter', [NewsletterSubscriptionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.store');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nSitemap: ".url('/sitemap.xml')."\n")
        ->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    return response()->view('sitemap', [
        'pages' => [
            '/',
            '/about',
            '/services',
            ...array_map(
                fn (string $service): string => route('services.show', ['service' => $service], false),
                array_keys(config('digital_services')),
            ),
            '/process',
            '/portfolio',
            '/insights',
            '/contact',
            '/privacy-policy',
            '/terms-of-service',
            ...PortfolioProject::query()
                ->where('is_published', true)
                ->pluck('slug')
                ->map(fn (string $slug): string => route('portfolio.show', ['project' => $slug], false))
                ->all(),
        ],
    ])->header('Content-Type', 'application/xml');
});
