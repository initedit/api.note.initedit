<?php

use IlluminateDatabaseMigrationsMigration;
use IlluminateDatabaseSchemaBlueprint;
use IlluminateSupportFacadesSchema;

class AddMarkdownContentFormatToNotesTab extends Migration
{
    public function up()
    {
        if (Schema::hasTable('notes_tab') && !Schema::hasColumn('notes_tab', 'content_format')) {
            Schema::table('notes_tab', function (Blueprint $table) {
                $table->string('content_format', 20)->default('markdown')->after('content');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('notes_tab') && Schema::hasColumn('notes_tab', 'content_format')) {
            Schema::table('notes_tab', function (Blueprint $table) {
                $table->dropColumn('content_format');
            });
        }
    }
}
