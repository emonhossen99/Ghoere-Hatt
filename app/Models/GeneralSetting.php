<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
