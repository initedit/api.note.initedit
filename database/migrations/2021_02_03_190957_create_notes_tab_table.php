<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotesTabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('notes_tab')) {
            return;
        }

        Schema::create('notes_tab', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->integer('id',false);
            // 191 * 4 bytes keeps the index within MariaDB 5.5's 767-byte limit.
            $table->string('slug', 191);
            $table->string('title',2000);
            $table->mediumText('content');
            $table->string('content_format', 20)->default('markdown');
            $table->integer('visibility');
            $table->integer('order_index');
            $table->integer('createdon');
            $table->integer('modifiedon')->nullable();
            $table->integer('status');
            $table->string('parent_id',100)->nullable();
            $table->index('slug');
            $table->index('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notes_tab');
    }
}
