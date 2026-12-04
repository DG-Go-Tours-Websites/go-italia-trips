<?php

use Database\Seeders\ItalySourceSyncSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Applies the second goitaliatrips.com copy pass (ItalySourceSyncSeeder) to a site that already has the Italy
 * catalogue, so the live site is updated on deploy. On a fresh install it does nothing: DatabaseSeeder runs it.
 */
return new class extends Migration
{
    public function up(): void
    {
        (new ItalySourceSyncSeeder)->run();
    }

    public function down(): void
    {
        // content only
    }
};
