<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcomPixel extends Model
{
    use HasFactory;

    protected $guarded = [];

    public const PLATFORMS = [
        'facebook' => 'Facebook / Meta Pixel',
        'tiktok' => 'TikTok Pixel',
        'google_analytics' => 'Google Analytics 4 (GA4)',
        'snapchat' => 'Snapchat Pixel',
        'pinterest' => 'Pinterest Tag',
        'twitter' => 'X (Twitter) Pixel',
        'linkedin' => 'LinkedIn Insight Tag',
    ];
}
