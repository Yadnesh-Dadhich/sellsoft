<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductStockLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('product_stock_locations')) {
            Schema::create('product_stock_locations', function (Blueprint $table) {
                $table->id();
                $table->integer('product_id')->unsigned();
                $table->integer('location_id')->unsigned();
                $table->float('qty_in_stock',10,2)->nullable();
                $table->float('re_order_level',10,2)->nullable();
                $table->float('preferred_stock_level',10,2)->nullable();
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
        Schema::dropIfExists('product_stock_locations');
    }
}
