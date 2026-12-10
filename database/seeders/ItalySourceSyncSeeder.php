<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Media;
use App\Models\Package;
use App\Models\Post;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Second pass of the goitaliatrips.com copy (2026-12-04): database/seeders/data/italy-sync.json + database/seed-images/src/*.
 * Brings the tours, cities, posts, team and reviews in line with the source site. Safe to run again:
 * it only creates what is missing and rewrites the copied fields. Runs from DatabaseSeeder and from the
 * migration 2026_12_04_000002 (so the live site is updated on deploy).
 */
class ItalySourceSyncSeeder extends Seeder
{
    public function run(): void
    {
        if (! Package::where('slug', 'italy-in-focus')->exists()) {
            return; // not the Italy catalogue
        }
        $d = json_decode((string) file_get_contents(database_path('seeders/data/italy-sync.json')), true);
        $this->images();
        $this->packages($d);
        $this->cities($d['cities']);
        $this->posts($d['posts']);
        $this->team($d['team']);
        $this->reviews($d['reviews']);
        foreach ($d['pages'] ?? [] as $key => $p) {
            // only while the page still holds the first import's text (an admin edit is kept)
            DB::table('pages')->where('key', $key)->where('content', 'like', '%'.$p['replace_if_contains'].'%')->update(['content' => $p['content'], 'updated_at' => now()]);
        }
        foreach ($d['settings'] as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now()]);
        }
        Setting::flush();
    }

    /** Every file in database/seed-images/src becomes a Media row named src/<file> (see Media::byOriginal). */
    private function images(): void
    {
        $svc = app(ImageService::class);
        foreach (glob(database_path('seed-images/src/*.*')) ?: [] as $file) {
            $name = 'src/'.basename($file);
            if (! Media::where('original_name', $name)->exists()) {
                $alt = Str::of(pathinfo($file, PATHINFO_FILENAME))->replaceMatches('/-?(scaled|\d+x\d+|[0-9a-f]{13})(-\d)?$/', '')->replaceMatches('/[-_.]+/', ' ')->trim()->ucfirst();
                $svc->store($file, (string) $alt, $name);
            }
        }
        Media::forgetCache();
    }

    private function packages(array $d): void
    {
        foreach ($d['packages'] as $slug => $p) {
            $package = Package::where('slug', $slug)->first();
            if (! $package) {
                continue;
            }
            // keep the day photos and highlight photos already chosen, by position
            $oldDays = $package->itinerary ?? [];
            $oldHl = $package->highlightItems();
            $package->fill([
                'itinerary' => array_map(fn ($day, $i) => array_filter($day + ['image' => $oldDays[$i]['image'] ?? null]), $p['itinerary'], array_keys($p['itinerary'])),
                'highlights' => array_map(fn ($h, $i) => $h + ['image' => $oldHl[$i]['image'] ?? null], $p['highlights'], array_keys($p['highlights'])),
                'accommodations' => $p['accommodations'],
                'inclusions' => $p['inclusions'],
                'review_count' => $p['review_count'], 'booked_today' => $p['booked_today'], 'time_left' => $p['time_left'],
            ] + array_intersect_key($p, array_flip(['price_from', 'price_was'])));
            $package->save();
        }
        // the home page rows: the same tours, in the same order, as on the source home page
        $home = array_flip($d['home']);
        foreach (Package::all() as $package) {
            $on = isset($home[$package->slug]);
            $package->forceFill(['is_featured' => $on, 'sort' => $on ? $home[$package->slug] + 1 : 100 + $package->sort % 100])->save();
        }
    }

    private function cities(array $cities): void
    {
        $sort = (int) Destination::max('sort');
        foreach ($cities as $c) {
            $city = Destination::where('slug', $c['slug'])->first() ?? Destination::create([
                'name' => $c['name'], 'slug' => $c['slug'], 'summary' => 'Explore handpicked tours, day trips, and experiences to find your perfect Italian getaway.',
                'description' => '<p>Explore handpicked tours, day trips, and experiences to find your perfect Italian getaway.</p>',
                'image' => Media::byOriginal('src/'.$c['image'])?->path, 'sort' => ++$sort, 'is_active' => true, 'seo_title' => "{$c['name']} Tours and Vacations",
            ]);
            foreach (Package::whereIn('slug', $c['packages'])->pluck('id') as $id) {
                if ((int) Package::find($id)->destination_id !== (int) $city->id) {
                    DB::table('destination_package')->insertOrIgnore(['destination_id' => $city->id, 'package_id' => $id]);
                }
            }
        }
        // the source lists the cities alphabetically
        foreach (Destination::orderBy('name')->get() as $i => $city) {
            $city->forceFill(['sort' => $i + 1])->save();
        }
    }

    private function posts(array $posts): void
    {
        foreach ($posts as $slug => $p) {
            $post = Post::where('slug', $slug)->first();
            if ($post && str_contains((string) $post->body, '[CONFIRM: article text')) {
                $post->update(['body' => \App\Support\Html::clean($p['body']), 'image' => Media::byOriginal('src/'.$p['image'])?->path ?? $post->image, 'noindex' => false]);
            }
        }
    }

    private function team(array $team): void
    {
        foreach ($team as $m) {
            $member = TeamMember::where('name', $m['name'])->first();
            // the card shows the short text (kept in `profile` by the first import); the See More pop-up shows the long one
            if ($member && $member->profile !== $m['profile']) {
                $member->update(['bio' => $member->profile ?: $member->bio, 'profile' => $m['profile'], 'role' => $member->role]);
            }
        }
    }

    private function reviews(array $reviews): void
    {
        foreach ($reviews as $i => $r) {
            $t = Testimonial::where('name', $r['name'])->first();
            if ($t) {
                $t->update(array_filter(['quote' => $r['quote'], 'location' => $r['location']]) + ['is_active' => true, 'sort' => $i + 1]);
            }
        }
    }
}
