<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use \App\Concerns\LogsActivity;

    protected $guarded = [];

    protected $casts = ['widths' => 'array'];

    private static ?array $byPath = null;

    /** Look up by stem path; one query per request. */
    public static function forPath(?string $path): ?self
    {
        if (! $path) {
            return null;
        }
        self::$byPath ??= static::query()->get()->keyBy('path')->all();

        return self::$byPath[$path] ?? null;
    }

    /** The photo whose stored path starts with "media/{stem}-" (stems are seeded as media/<stem>-<random>); uses the same one-query lookup as forPath(). */
    public static function byStem(string $stem): ?self
    {
        self::$byPath ??= static::query()->get()->keyBy('path')->all();
        $prefix = "media/{$stem}-";
        foreach (self::$byPath as $path => $media) {
            if (str_starts_with($path, $prefix)) {
                return $media;
            }
        }

        return null;
    }

    private static ?array $byOriginal = null;

    /** The photo stored from a given file name (original_name), e.g. src/venice-6abd111082cf0.webp for the images copied from goitaliatrips.com. */
    public static function byOriginal(string $name): ?self
    {
        self::$byOriginal ??= static::query()->whereNotNull('original_name')->get()->keyBy('original_name')->all();

        return self::$byOriginal[$name] ?? null;
    }

    /** The path of a photo copied from goitaliatrips.com, by its file name there (see database/seed-images/src). */
    public static function src(?string $file): ?string
    {
        return $file ? self::byOriginal('src/'.basename($file))?->path : null;
    }

    /** Drop the per-request lookups (after new rows were added in the same process). */
    public static function forgetCache(): void
    {
        self::$byPath = null;
        self::$byOriginal = null;
    }

    public function url(?int $width = null): string
    {
        $width ??= max($this->widths);

        // ?v= changes when the image is re-encoded in place (images:import-seed), so visitors never keep a stale cached photo
        return Storage::disk('public')->url("{$this->path}-{$width}.webp").'?v='.($this->updated_at?->timestamp ?? 0);
    }

    public function srcset(): string
    {
        return collect($this->widths)->sort()->map(fn ($w) => $this->url($w)." {$w}w")->implode(', ');
    }
}
