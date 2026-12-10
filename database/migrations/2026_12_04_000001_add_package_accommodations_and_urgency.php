<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fields shown on goitaliatrips.com tour pages and cards (copied 2026-12-04):
 * accommodations (the "Overnights" tab, rich text), people booked today / time left (card badges, "people going" stat).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->text('accommodations')->nullable()->after('exclusions');
            $t->unsignedSmallInteger('booked_today')->nullable()->after('review_count');
            $t->string('time_left', 40)->nullable()->after('booked_today');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->dropColumn(['accommodations', 'booked_today', 'time_left']);
        });
    }
};
