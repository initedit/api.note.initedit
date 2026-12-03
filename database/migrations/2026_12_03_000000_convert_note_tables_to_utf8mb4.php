<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConvertNoteTablesToUtf8mb4 extends Migration
{
    /**
     * Convert existing note tables so they can store 4-byte Unicode characters.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('notes')) {
            DB::statement(
                'ALTER TABLE `notes` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
            );
        }

        if (Schema::hasTable('notes_tab')) {
            DB::statement(
                'ALTER TABLE `notes_tab` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
            );
        }
    }

    /**
     * Do not downgrade these tables: doing so could destroy stored emoji.
     *
     * @return void
     */
    public function down()
    {
        // Intentionally left empty because reverting to 3-byte utf8 is lossy.
    }
}
