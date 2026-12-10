<?php

use IlluminateDatabaseMigrationsMigration;
use IlluminateDatabaseSchemaBlueprint;
use IlluminateSupportFacadesSchema;

class AddPasswordSaltToNotes extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('notes', 'password_salt')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->string('password_salt', 64)->nullable()->after('password');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('notes', 'password_salt')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->dropColumn('password_salt');
            });
        }
    }
}
