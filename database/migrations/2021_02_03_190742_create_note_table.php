<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNoteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('notes')) {
            return;
        }

        Schema::create('notes', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            // 191 * 4 bytes keeps the unique index within MariaDB 5.5's 767-byte limit.
            $table->string('slug', 191)->unique();
            $table->integer('status')->nullable();
            $table->string('type', 20)->nullable();
            $table->string('password', 400)->nullable();
            $table->string('password_salt', 64)->nullable();
            $table->integer('createdon');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notes');
    }
}
