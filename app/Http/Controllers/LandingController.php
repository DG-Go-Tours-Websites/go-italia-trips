<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Support\Seo;

/**
 * The nine Google Ads landing pages copied from goitaliatrips.com (group-tours, private-tours, ...).
 * Copy lives in database/seeders/data/landings.json; photos are Media rows named src/<file> (Media::src()).
 */
class LandingController extends Controller
{
    public const SLUGS = ['group-tours', 'private-tours', 'honeymoon-tours', 'small-group-tours', 'senior-tours', 'luxury-tours', 'escorted-tours', 'women-tours', 'selfdrive-tours'];

    public static function data(): array
    {
        static $data;

        return $data ??= json_decode((string) file_get_contents(database_path('seeders/data/landings.json')), true) ?: [];
    }

    public function show(string $slug)
    {
        $l = self::data()[$slug] ?? abort(404);
        $order = array_flip($l['featured']['packages'] ?? []);
        $packages = Package::published()->with('tourType')->whereIn('slug', array_keys($order))->get()
            ->sortBy(fn ($p) => $order[$p->slug])->values();

        return view('landing.show', [
            'l' => $l, 'packages' => $packages,
            'seo' => Seo::make($l['title'], $l['hero']['lead'] ?? null, ['image' => \App\Models\Media::src($l['hero']['bg'] ?? null)]),
        ]);
    }
}
