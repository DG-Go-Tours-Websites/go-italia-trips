<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;

class HomeController extends Controller
{
    public function __invoke()
    {
        $page = Page::byKey('home');

        return view('home', [
            'page' => $page,
            'posts' => Post::published()->take(6)->get(),
            'testimonials' => Testimonial::active()->get(),
            'tourTypes' => TourType::active()->get(),
            // the home rows show the tours ticked 'Featured on the home page', in sort order (as on goitaliatrips.com)
            'packages' => Package::published()->where('is_featured', true)->orderBy('sort')->with(['tourType', 'destination', 'images'])->get(),
            'seo' => Seo::make($page->seo_title, $page->meta_description, [
                'image' => $page->og_image, 'noindex' => $page->noindex,
            ]),
        ]);
    }
}
