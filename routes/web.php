<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TourTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Unlisted design test page: no menu link, noindex, not in the sitemap.

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package:slug}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/travel-styles', [\App\Http\Controllers\TravelStyleController::class, 'index'])->name('travel-styles.index');
Route::get('/travel-styles/{slug}', [\App\Http\Controllers\TravelStyleController::class, 'show'])->name('travel-styles.show');
Route::get('/tours/{slug}', [TourTypeController::class, 'show'])->name('tours.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/meet-our-team', [PageController::class, 'team'])->name('team');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/photo-credits', [PageController::class, 'credits'])->name('credits');

Route::get('/guides', [BlogController::class, 'index'])->name('blog.index');
Route::get('/guides/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// Every enquiry form posts here.
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');
Route::get('/thank-you', [EnquiryController::class, 'thankYou'])->name('thank-you');

// goitaliatrips.com (WordPress) URLs -> the pages here, so old links and ads keep working.
foreach (['/about-us' => '/about', '/contact-us' => '/contact', '/frequently-asked-questions' => '/faqs', '/meet-the-team' => '/meet-our-team', '/blog' => '/guides',
    '/self-drive' => '/tours/self-drive', '/chauffeur-driven' => '/tours/chauffeur-driven', '/coach-tours' => '/tours/coach-tours', '/new-coach-tours' => '/tours/coach-tours',
    '/cities' => '/destinations', '/traveler-types' => '/travel-styles',
    '/winter-wonders-why-iceland-is-the-ultimate-cold-weather-destination-2' => '/guides/10-must-see-destinations-on-your-italian-road-trip',
    '/discovering-icelands-hidden-gems-beyond-the-tourist-trails' => '/guides/a-taste-of-italy-must-try-dishes-and-regional-food-experiences',
    '/top-10-must-see-destinations-in-iceland-for-first-time-travelers' => '/guides/how-to-plan-the-perfect-italian-honeymoon-tips-and-top-destinations'] as $from => $to) {
    Route::permanentRedirect($from, $to);
}
Route::get('/city/{slug}', fn (string $slug) => redirect('/destinations/'.$slug, 301))->where('slug', '[a-z0-9-]+');
Route::get('/traveler-types/{slug}', fn (string $slug) => redirect('/travel-styles/'.$slug, 301))->where('slug', '[a-z0-9-]+');
Route::get('/package/{slug}', fn (string $slug) => redirect('/packages/'.$slug, 301))->where('slug', '[a-z0-9-]+');

// The Google Ads landing pages copied from goitaliatrips.com (own slim header and footer).
Route::get('/{slug}', [\App\Http\Controllers\LandingController::class, 'show'])->whereIn('slug', \App\Http\Controllers\LandingController::SLUGS)->name('landing.show');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

require __DIR__.'/admin.php';

// Unknown URLs run through the web middleware (session, CSRF) so the custom 404 page can show the enquiry modal.
Route::fallback(fn () => abort(404));
Route::post('/subscribe', [\App\Http\Controllers\NewsletterController::class, 'store'])->middleware('throttle:3,1')->name('subscribe');
