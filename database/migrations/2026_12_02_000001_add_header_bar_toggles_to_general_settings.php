<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'show_announcement_bar')) {
                    $table->boolean('show_announcement_bar')->default(true)->after('show_currency_switcher');
                }
                if (!Schema::hasColumn('general_settings', 'show_top_utility_bar')) {
                    $table->boolean('show_top_utility_bar')->default(true)->after('show_announcement_bar');
                }
            });

            if (Schema::hasTable('announcements')) {
                $hasAnnouncementRow = DB::table('announcements')->exists();
                if ($hasAnnouncementRow) {
                    $isAnnouncementActive = DB::table('announcements')->where('status', 1)->exists() ? 1 : 0;
                    DB::table('general_settings')->update(['show_announcement_bar' => $isAnnouncementActive]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (Schema::hasColumn('general_settings', 'show_top_utility_bar')) {
                    $table->dropColumn('show_top_utility_bar');
                }
                if (Schema::hasColumn('general_settings', 'show_announcement_bar')) {
                    $table->dropColumn('show_announcement_bar');
                }
            });
        }
    }
};
