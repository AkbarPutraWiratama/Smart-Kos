<?php

namespace App\Models;

use App\Models\LocationPhoto;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'google_maps_url',
        'description',
        'photo_path',
        'floor_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'floor_count' => 'integer',
        ];
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(LocationPhoto::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function financialRecords(): HasMany
    {
        return $this->hasMany(FinancialRecord::class);
    }

    public function postTargets(): HasMany
    {
        return $this->hasMany(PostTarget::class);
    }

    public function hasOccupiedRooms(): bool
    {
        return $this->rooms()->whereHas('activeAssignment')->exists();
    }

    /**
     * Resolve short Google Maps links (maps.app.goo.gl / goo.gl/maps) by following redirects.
     */
    public static function resolveShortMapUrl(string $url): string
    {
        if (! preg_match('~^https?://(maps\.app\.goo\.gl|goo\.gl/maps)/~i', $url)) {
            return $url;
        }

        $current = $url;

        try {
            for ($i = 0; $i < 4; $i++) {
                $response = Http::timeout(4)
                    ->withOptions(['allow_redirects' => false])
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                    ->get($current);

                $location = $response->header('Location');
                if (! $location) {
                    // Fallback: some shorteners return 200 HTML with og:url / canonical / meta refresh
                    $body = $response->body();
                    if (preg_match('~(?:property=["\']og:url["\']|rel=["\']canonical["\'])\s+content=["\']([^"\']+)["\']|href=["\'](https://(?:www\.)?google\.com/maps/[^"\']+)["\']~i', $body, $m)) {
                        $location = html_entity_decode($m[1] ?: $m[2]);
                    } else {
                        break;
                    }
                }

                // Handle relative redirect if any
                if (str_starts_with($location, '/')) {
                    $parsed = parse_url($current);
                    $location = ($parsed['scheme'] ?? 'https') . '://' . ($parsed['host'] ?? '') . $location;
                }

                // If Google consent page intercepts, extract the target URL from continue=
                if (str_contains($location, 'consent.google.com')) {
                    $parsed = parse_url($location);
                    parse_str($parsed['query'] ?? '', $qs);
                    if (! empty($qs['continue'])) {
                        $current = $qs['continue'];
                        break;
                    }
                }

                $current = $location;

                if (str_contains($current, 'google.com/maps') || str_contains($current, 'maps.google.')) {
                    break;
                }
            }
        } catch (\Throwable) {
            return $url;
        }

        return $current ?: $url;
    }

    /**
     * Generate an embeddable Google Maps iframe URL from google_maps_url or address.
     */
    public function getMapEmbedUrlAttribute(): string
    {
        $url = $this->google_maps_url;
        $fallbackAddress = $this->address ?? $this->name;

        if ($url && preg_match('~^https?://(maps\.app\.goo\.gl|goo\.gl/maps)/~i', $url)) {
            if (! app()->runningUnitTests()) {
                $cacheKey = 'smart_kos_map_resolve_' . md5($url);
                $cached = Cache::get($cacheKey);
                if (is_string($cached) && $cached !== '') {
                    $url = $cached;
                } else {
                    $resolved = self::resolveShortMapUrl($url);
                    if ($resolved !== $url) {
                        Cache::put($cacheKey, $resolved, 86400);
                        $url = $resolved;
                    }
                }
            }
        }

        // If it's already an embed URL, use as-is
        if ($url && str_contains($url, 'maps/embed')) {
            return $url;
        }

        if ($url && (str_contains($url, 'maps.google') || str_contains($url, 'google.com/maps') || str_contains($url, 'goo.gl'))) {
            $parsed = parse_url($url);
            parse_str($parsed['query'] ?? '', $qs);

            // 1. Exact pin coordinates from Google Maps data parameter (!3dLAT!4dLNG)
            if (preg_match('~!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)~', $url, $m)) {
                $query = $m[1] . ',' . $m[2];
            } elseif (! empty($qs['q'])) {
                $query = $qs['q'];
            } elseif (! empty($qs['query'])) {
                $query = $qs['query'];
            } elseif (preg_match('~/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)~', $url, $m)) {
                $query = $m[1] . ',' . $m[2];
            } elseif (preg_match('~/place/([^/@?]+)~', $url, $m)) {
                $query = urldecode(str_replace('+', ' ', $m[1]));
            } else {
                $query = $fallbackAddress;
            }

            return 'https://maps.google.com/maps?q=' . urlencode($query) . '&output=embed&hl=id';
        }

        return 'https://maps.google.com/maps?q=' . urlencode($fallbackAddress) . '&output=embed&hl=id';
    }

    /**
     * Generate a clickable Google Maps URL for "Buka Maps" links.
     * Converts /maps/embed URLs into standard Google Maps search URLs so they open cleanly in browser/app.
     */
    public function getMapLinkUrlAttribute(): ?string
    {
        $url = $this->google_maps_url;
        if (! $url) {
            return null;
        }

        if (! str_contains($url, 'maps/embed')) {
            return $url;
        }

        // In Google Maps embed pb= parameter, !2d is longitude and !3d is latitude
        if (preg_match('~!2d(-?\d+(?:\.\d+)?)!3d(-?\d+(?:\.\d+)?)~', $url, $m)) {
            return 'https://www.google.com/maps/search/?api=1&query=' . $m[2] . ',' . $m[1];
        }

        $parsed = parse_url($url);
        parse_str($parsed['query'] ?? '', $qs);

        if (! empty($qs['q'])) {
            return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($qs['q']);
        }

        if (! empty($qs['query'])) {
            return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($qs['query']);
        }

        // Fallback to place name in pb= (!2s...)
        if (preg_match('~!2s([^!&]+)~', $url, $m)) {
            return 'https://www.google.com/maps/search/?api=1&query=' . urlencode(urldecode($m[1]));
        }

        $fallback = $this->address ?? $this->name;

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($fallback);
    }
}
