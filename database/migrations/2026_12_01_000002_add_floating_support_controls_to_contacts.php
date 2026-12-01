<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('contacts')) {
            Schema::table('contacts', function (Blueprint $table) {
                if (!Schema::hasColumn('contacts', 'show_support_widget')) {
                    $table->boolean('show_support_widget')->default(true)->after('status');
                }
                if (!Schema::hasColumn('contacts', 'show_whatsapp')) {
                    $table->boolean('show_whatsapp')->default(true)->after('show_support_widget');
                }
                if (!Schema::hasColumn('contacts', 'whatsapp_number')) {
                    $table->string('whatsapp_number', 50)->nullable()->after('show_whatsapp');
                }
                if (!Schema::hasColumn('contacts', 'whatsapp_label')) {
                    $table->string('whatsapp_label', 60)->nullable()->after('whatsapp_number');
                }
                if (!Schema::hasColumn('contacts', 'show_messenger')) {
                    $table->boolean('show_messenger')->default(true)->after('whatsapp_label');
                }
                if (!Schema::hasColumn('contacts', 'messenger_link')) {
                    $table->string('messenger_link', 255)->nullable()->after('show_messenger');
                }
                if (!Schema::hasColumn('contacts', 'messenger_label')) {
                    $table->string('messenger_label', 60)->nullable()->after('messenger_link');
                }
                if (!Schema::hasColumn('contacts', 'show_call')) {
                    $table->boolean('show_call')->default(true)->after('messenger_label');
                }
                if (!Schema::hasColumn('contacts', 'call_number')) {
                    $table->string('call_number', 50)->nullable()->after('show_call');
                }
                if (!Schema::hasColumn('contacts', 'call_label')) {
                    $table->string('call_label', 60)->nullable()->after('call_number');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('contacts')) {
            Schema::table('contacts', function (Blueprint $table) {
                $cols = [
                    'show_support_widget',
                    'show_whatsapp',
                    'whatsapp_number',
                    'whatsapp_label',
                    'show_messenger',
                    'messenger_link',
                    'messenger_label',
                    'show_call',
                    'call_number',
                    'call_label',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('contacts', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
