<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('purchase_order_items')) {
            Schema::create('purchase_order_items', function (Blueprint $table) {
                $table->id();
                $table->integer('purchase_order_id')->nullable();
                $table->integer('item_id')->nullable();
                $table->integer('order_qty')->nullable();
                $table->float('item_price', 8, 2)->nullable();
                $table->float('item_discount', 8, 2)->nullable();
                $table->float('item_total', 8, 2)->nullable();
                $table->tinyInteger('is_delete')->default(0); 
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
        Schema::dropIfExists('purchase_order_items');
    }
}
