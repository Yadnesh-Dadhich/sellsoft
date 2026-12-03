<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatrixItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('matrix_items', function (Blueprint $table) {
            $table->id();
            $table->integer('parent_item_id')->unsigned()->nullable();
            $table->string('matrix_sku_code')->nullable();
            $table->string('matrix_name')->nullable();
            $table->string('barcode')->nullable();
            $table->integer('location')->unsigned()->nullable();
            $table->float('quantity', 10, 2)->nullable();
            $table->float('re_order_level', 10, 2)->nullable();
            $table->float('preferred_stock_level', 10, 2)->nullable();
            $table->float('unit_cost', 10, 2)->nullable();
            $table->tinyInteger('is_delete')->unsigned()->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('matrix_items');
    }
}
