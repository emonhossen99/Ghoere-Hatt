<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function product()
    {
        return $this->hasOne(Product::class, 'id', 'product_id')
            ->select('id', 'name', 'slug', 'old_price', 'new_price')
            ->with('image');
    }

    public function images()
    {
        return $this->hasMany(CampaignReview::class, 'campaign_id')->select('id', 'image', 'campaign_id');
    }

    /**
     * Check whether HTML rich-text actually contains visible text or images.
     */
    public static function hasRichContent(?string $html): bool
    {
        if ($html === null || trim($html) === '') {
            return false;
        }
        if (preg_match('/<img\b/i', $html)) {
            return true;
        }
        $plain = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/[\x{00A0}\s]+/u', '', (string) $plain);
        return $plain !== '';
    }

    /**
     * Extract a normalized YouTube embed URL from a video ID or URL.
     */
    public function youtubeEmbedUrl(): ?string
    {
        $raw = trim((string) $this->video);
        if ($raw === '') {
            return null;
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $raw)) {
            return 'https://www.youtube.com/embed/' . $raw;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([a-zA-Z0-9_-]{11})~i', $raw, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        if (filter_var($raw, FILTER_VALIDATE_URL) && str_starts_with(strtolower($raw), 'https://')) {
            return $raw;
        }

        return null;
    }

    /**
     * Return non-empty gallery image paths in display order.
     */
    public function galleryImages(): array
    {
        return array_values(array_filter([
            $this->image_one,
            $this->image_two,
            $this->image_three,
        ], fn ($img) => is_string($img) && trim($img) !== ''));
    }

    /**
     * Return non-empty Why Choose Us bullet points split by newline.
     */
    public function whyChooseList(): array
    {
        $raw = trim((string) $this->why_choose_points);
        if ($raw === '') {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $raw)),
            fn ($line) => $line !== ''
        ));
    }
}
