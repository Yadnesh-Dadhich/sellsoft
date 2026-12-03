<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKitItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('kit_items')) {
            Schema::create('kit_items', function (Blueprint $table) {
                $table->id();
                $table->integer('product_id')->unsigned()->nullable();
                $table->integer('sub_product_id')->unsigned()->nullable();
                $table->float('quantity')->nullable();
                $table->string('type')->nullable();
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
        Schema::dropIfExists('kit_items');
    }
}
