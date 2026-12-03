<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('settings_history')) {
            Schema::create('settings_history', function (Blueprint $table) {
                $table->id();
                $table->integer('changed_by_user_id')->nullable()->unsigned();
                $table->string('changed_by_user_name')->nullable();
                $table->text('old_settings')->nullable();
                $table->text('new_settings')->nullable();
                $table->date('date')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings_history');
    }
}
