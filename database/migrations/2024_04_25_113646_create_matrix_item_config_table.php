<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatrixItemConfigTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('matrix_item_config')) {
            Schema::create('matrix_item_config', function (Blueprint $table) {
                $table->id();
                $table->string('field')->nullable();
                $table->text('value')->nullable();
                $table->tinyInteger('is_delete')->unsigned()->default(0);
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
        Schema::dropIfExists('matrix_item_config');
    }
}
