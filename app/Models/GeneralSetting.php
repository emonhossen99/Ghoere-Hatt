<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class GeneralSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'white_logo',
        'dark_logo',
        'favicon',
        'copyright',
        'description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'static_pages_meta',
        'facebook_domain_verification',
        'google_site_verification',
        'custom_css',
        'custom_head_html',
        'custom_body_html',
        'show_language_switcher',
        'show_currency_switcher',
        'show_announcement_bar',
        'show_top_utility_bar',
        'status',
        'primary_color',
        'secondary_color',
        'header_color',
        'header_text_color',
        'button_color',
        'button_text_color',
        'footer_color',
    ];

    protected $casts = [
        'static_pages_meta' => 'array',
    ];

    /**
     * Keep Announcement visibility aligned with the general_settings toggle.
     */
    public static function syncAnnouncementVisibility(bool $visible): void
    {
        if (!Schema::hasTable('announcements')) {
            return;
        }

        $announcement = Announcement::first();
        if ($announcement) {
            $announcement->update(['status' => $visible ? 1 : 0]);
        } elseif ($visible) {
            Announcement::create([
                'text' => 'Welcome to our store! Enjoy fast delivery & special discounts.',
                'bg_color' => '#fe5200',
                'text_color' => '#ffffff',
                'status' => 1,
            ]);
        }
    }
}
