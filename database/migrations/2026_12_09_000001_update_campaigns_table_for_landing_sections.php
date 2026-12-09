<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('campaigns')) {
            return;
        }

        Schema::table('campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('campaigns', 'banner_title')) {
                $table->string('banner_title', 255)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('campaigns', 'banner')) {
                $table->text('banner')->nullable()->after('banner_title');
            }
            if (!Schema::hasColumn('campaigns', 'video')) {
                $table->string('video', 255)->nullable()->after('banner');
            }
            if (!Schema::hasColumn('campaigns', 'short_description_title')) {
                $table->string('short_description_title', 255)->nullable()->after('video');
            }
            if (!Schema::hasColumn('campaigns', 'description_title')) {
                $table->string('description_title', 255)->nullable()->after('short_description');
            }
            if (!Schema::hasColumn('campaigns', 'why_choose_title')) {
                $table->string('why_choose_title', 255)->nullable()->after('description');
            }
            if (!Schema::hasColumn('campaigns', 'why_choose_points')) {
                $table->text('why_choose_points')->nullable()->after('why_choose_title');
            }
            if (!Schema::hasColumn('campaigns', 'why_choose_image')) {
                $table->text('why_choose_image')->nullable()->after('why_choose_points');
            }
        });

        // Make optional text fields nullable without requiring doctrine/dbal
        DB::statement('ALTER TABLE `campaigns` MODIFY `short_description` TEXT NULL');
        DB::statement('ALTER TABLE `campaigns` MODIFY `description` TEXT NULL');
        DB::statement('ALTER TABLE `campaigns` MODIFY `review` TEXT NULL');
        if (Schema::hasColumn('campaigns', 'image_one')) {
            DB::statement('ALTER TABLE `campaigns` MODIFY `image_one` TEXT NULL');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('campaigns')) {
            return;
        }

        Schema::table('campaigns', function (Blueprint $table) {
            foreach ([
                'banner_title',
                'banner',
                'video',
                'short_description_title',
                'description_title',
                'why_choose_title',
                'why_choose_points',
                'why_choose_image',
            ] as $col) {
                if (Schema::hasColumn('campaigns', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
