<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Loads the content copied from goitaliatrips.com (2026-12-03): database/seeders/data/italy.json + database/seed-images/it-*.jpg.
 * REPLACES all catalogue and page content, so only run it on a new site (it does nothing if the tours are already loaded).
 * Reviews are imported HIDDEN until they are confirmed as real.
 */
class ItalySeeder extends Seeder
{
    private array $d;

    private array $paths = [];

    public function run(): void
    {
        if (DB::table('packages')->where('slug', 'italy-in-focus')->exists()) {
            return;
        }
        $this->d = json_decode((string) file_get_contents(database_path('seeders/data/italy.json')), true);
        $this->images();

        foreach (['package_travel_style', 'destination_package', 'package_images', 'faqs', 'packages', 'travel_styles', 'destinations', 'tour_types', 'testimonials', 'team_members', 'posts'] as $table) {
            DB::table($table)->delete();
        }
        $this->catalogue();
        $this->content();
    }

    private function images(): void
    {
        $svc = app(ImageService::class);
        foreach ($this->d['images'] as $slug => $info) {
            $file = database_path("seed-images/{$slug}.jpg");
            if (! is_file($file)) {
                continue;
            }
            $media = Media::where('original_name', "{$slug}.jpg")->first() ?: $svc->store($file, $info['alt'], "{$slug}.jpg");
            $this->paths[$slug] = $media->path;
        }
    }

    private function path(?string $slug): ?string
    {
        return $slug ? ($this->paths[$slug] ?? null) : null;
    }

    private function row(string $table, array $values): int
    {
        return DB::table($table)->insertGetId($values + ['created_at' => now(), 'updated_at' => now()]);
    }

    private function catalogue(): void
    {
        $types = $cities = $styles = [];
        foreach ($this->d['types'] as $i => $t) {
            $types[$t['slug']] = $this->row('tour_types', [
                'name' => $t['name'], 'slug' => $t['slug'], 'icon' => $t['icon'], 'summary' => $t['summary'], 'description' => '<p>'.e($t['text']).'</p>',
                'inclusions' => $t['inclusions'], 'highlights' => $t['inclusions'], 'image' => $this->path($t['image']), 'sort' => $i + 1, 'is_active' => true,
                'seo_title' => "{$t['name']} Tours of Italy",
            ]);
        }
        foreach ($this->d['cities'] as $i => $c) {
            $cities[$c['slug']] = $this->row('destinations', [
                'name' => $c['name'], 'slug' => $c['slug'], 'tagline' => $c['tagline'], 'summary' => $c['summary'], 'description' => '<p>'.e($c['summary']).'</p>',
                'image' => $this->path($c['image']), 'sort' => $i + 1, 'is_active' => true, 'seo_title' => "{$c['name']} Tours and Vacations",
            ]);
        }
        foreach ($this->d['styles'] as $i => $s) {
            // no stand-alone photo on the source site: borrow the cover of the first tour in this style
            $first = collect($this->d['packages'])->first(fn ($p) => in_array($s['slug'], $p['styles'], true) && $p['images']);
            $styles[$s['slug']] = $this->row('travel_styles', [
                'name' => $s['name'], 'slug' => $s['slug'], 'tagline' => $s['tagline'], 'summary' => $s['summary'],
                'image' => $this->path('it-card-'.$s['slug']) ?: $this->path($s['image']) ?: $this->path($first['images'][0] ?? null), 'sort' => $i + 1, 'is_active' => true,
                'seo_title' => "Italy Tours for {$s['name']}",
            ]);
        }

        foreach ($this->d['packages'] as $i => $p) {
            $type = collect($this->d['types'])->firstWhere('slug', $p['type']);
            $main = $p['cities'][0] ?? 'rome';
            $id = $this->row('packages', [
                'tour_type_id' => $types[$p['type']], 'destination_id' => $cities[$main], 'title' => $p['title'], 'slug' => $p['slug'], 'nights' => $p['nights'],
                'price_from' => $p['price'], 'price_was' => $p['was'], 'currency' => 'USD', 'summary' => \Illuminate\Support\Str::limit($p['intro'], 180, '...', true), 'description' => '<p>'.e($p['intro']).'</p>',
                'highlights' => json_encode($p['highlights']), 'itinerary' => json_encode(array_map(fn ($d) => ['title' => $d['title'], 'body' => $d['body'], 'image' => $this->path($d['image'] ?? null)], $p['days'])),
                'inclusions' => json_encode($p['inclusions']), 'exclusions' => json_encode([]),
                'is_published' => true, 'is_featured' => $i < 6, 'is_sample' => false, 'sort' => $i + 1,
                'meta_description' => mb_substr("{$p['nights']}-night {$type['name']} tour of Italy. {$p['intro']}", 0, 300),
                'og_image' => $this->path($p['images'][0] ?? null),
            ]);
            foreach ($p['images'] as $n => $slug) {
                if ($path = $this->path($slug)) {
                    $this->row('package_images', ['package_id' => $id, 'path' => $path, 'alt' => $this->d['images'][$slug]['alt'], 'sort' => $n]);
                }
            }
            foreach (array_slice($p['cities'], 1) as $c) {
                DB::table('destination_package')->insertOrIgnore(['destination_id' => $cities[$c], 'package_id' => $id]);
            }
            foreach ($p['styles'] as $s) {
                if (isset($styles[$s])) {
                    DB::table('package_travel_style')->insertOrIgnore(['package_id' => $id, 'travel_style_id' => $styles[$s]]);
                }
            }
        }
    }

    private function content(): void
    {
        foreach ($this->d['faqs'] as $i => [$q, $a]) {
            $this->row('faqs', ['question' => $q, 'answer' => $a, 'sort' => $i + 1, 'is_active' => true]);
        }
        foreach ($this->d['team'] as $i => $m) {
            $this->row('team_members', ['name' => $m['name'], 'role' => $m['role'], 'bio' => mb_substr($m['bio'], 0, 250), 'profile' => $m['bio'], 'image' => $this->path($m['image']), 'sort' => $i + 1, 'is_active' => true]);
        }
        foreach ([['John Carter', 'GoItaliaTrips planned the perfect getaway for us. The itinerary was seamless, and every stop felt magical. Highly recommended!'],
            ['Emma Taylor', 'Our honeymoon was unforgettable thanks to GoItaliaTrips. Stunning destinations, amazing food, and flawless planning. Couldn’t have asked for more!'],
            ['Noah Smith', 'The self-drive tour exceeded our expectations. Every detail was handled beautifully, making it stress-free and so enjoyable. Thank you!'],
            ['Sophia Martinez', 'Our guided tour through Italy was outstanding from start to finish. Beautiful hotels, knowledgeable guides, and a perfectly paced itinerary made the entire experience relaxing and memorable. We felt supported every step of the way and can’t wait to travel again.'],
            ['Daniel Roberts', 'From planning to arrival home, GoItaliaTrips made everything effortless. The chauffeur-driven experience was comfortable, flexible, and incredibly well organized. We discovered incredible places we would have never found on our own. Truly a first-class Italian journey.'],
            ['Olivia Bennett', 'Our Italy vacation was perfectly tailored to our interests. The balance of iconic sights and local experiences was spot on, and the support throughout the trip gave us total peace of mind. An amazing way to explore Italy without any stress.']] as $i => [$name, $quote]) {
            $this->row('testimonials', ['name' => $name, 'quote' => $quote, 'location' => ['April 2024', '5 days ago', '7 days ago', '12 days ago', 'March 2024', 'February 2024'][$i] ?? null, 'source' => 'See it on Google', 'is_placeholder' => false, 'is_active' => false, 'sort' => $i + 1]);
        }
        foreach (['10 Must-See Destinations on Your Italian Road Trip' => 'it-site-amalfi', 'A Taste of Italy: Must-Try Dishes and Regional Food Experiences' => 'it-site-tuscany', 'How to Plan the Perfect Italian Honeymoon: Tips and Top Destinations' => 'it-site-como'] as $title => $image) {
            $this->row('posts', ['title' => $title, 'slug' => \Illuminate\Support\Str::slug($title), 'excerpt' => $title, 'category' => 'Blog',
                'body' => '<p>[CONFIRM: article text. The source site lists this title without a published article.]</p>', 'image' => $this->path($image),
                'is_published' => true, 'published_at' => '2024-11-05 00:00:00', 'noindex' => true]);
        }

        $hero = $this->path('it-site-venice');
        $pages = [
            'home' => ['Home', null, 'Go Italia Trips | Italy Vacation Packages and Tours', 'Personalized Italy vacation packages: self-drive, coach and chauffeur-driven tours. Request your custom quote.'],
            'about' => ['About Us', '<p>At Go Italia Trips, we specialize in creating memorable travel experiences across one of the world’s most captivating destinations. From historic cities and rolling countryside to dramatic coastlines and alpine lakes, our journeys are designed to immerse you in the true essence of Italy.</p><p>Whether you’re seeking the freedom of a self-drive adventure, the comfort of a chauffeur-driven journey, or the ease of a well-organized coach tour, we deliver travel experiences that are seamless, flexible, and thoughtfully planned. Our mission is simple: to help travelers experience Italy at their own pace, check off their bucket lists, and enjoy a truly rewarding journey shaped around how they want to travel.</p><h2>Our Story</h2><p>Go Italia Trips was born from a genuine passion for travel and a deep connection to Italy’s culture, history, and landscapes. What began as sharing local insight grew into a trusted travel company helping couples, families, and explorers experience Italy in a meaningful way. We learned that travelers want freedom without stress, knowing every detail is planned while still allowing flexibility.</p><p>Today, we’re proud to help guests discover Italy through authentic experiences, iconic destinations, and thoughtfully crafted journeys they remember long after returning home.</p>', 'About Us', 'About Go Italia Trips: personalized Italy journeys.'],
            'team' => ['Meet The Team', '<p>Behind every unforgettable journey is a passionate team.</p>', 'Meet the Team', 'The Go Italia Trips travel experts.'],
            'contact' => ['Contact Us', '<p>Have questions about one of our packages or need assistance with bookings? Our team of travel experts is here to help you every step of the way.</p>', 'Contact Us', 'Contact Go Italia Trips.'],
            'terms' => ['Terms and Conditions', $this->d['terms'], 'Terms and Conditions', 'Terms and Conditions.'],
            'privacy' => ['Privacy Policy', $this->d['privacy'], 'Privacy Policy', 'Privacy Policy.'],
        ];
        foreach ($pages as $key => [$title, $content, $seo, $meta]) {
            $existing = DB::table('pages')->where('key', $key)->first();
            $values = ['title' => $title, 'content' => $content, 'seo_title' => $seo, 'meta_description' => $meta, 'og_image' => $hero,
                'data' => json_encode(['hero_image' => $hero]), 'updated_at' => now()];
            $existing ? DB::table('pages')->where('id', $existing->id)->update($values) : $this->row('pages', $values + ['key' => $key]);
        }

        foreach ([
            'brand_name' => 'Go Italia Trips', 'company_name' => 'Go Italia Trips', 'phone' => '+13465531303', 'phone_display' => '+1 346 553 1303',
            'email' => 'tommy@goitaliatrips.com', 'address' => 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW',
            'facebook_url' => 'https://www.facebook.com/', 'instagram_url' => 'https://www.instagram.com/',
            'footer_text' => 'When you book with Go Italia Trips, pricing is clear and transparent, with no hidden fees or unexpected charges. Your personalized itinerary outlines exactly what’s included, giving you full confidence and control when planning your Italian journey.',
        ] as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'created_at' => now(), 'updated_at' => now()]);
        }
        \App\Models\Setting::flush();
    }
}
