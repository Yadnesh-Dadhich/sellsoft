<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('sales_order_items')){
            Schema::create('sales_order_items', function (Blueprint $table) {
                $table->id();
                $table->integer('sales_order_id')->nullable();
                $table->integer('item_id')->nullable();
                $table->integer('order_qty')->nullable();
                $table->float('item_price',8,2)->nullable();
                $table->float('item_discount',8,2)->nullable();
                $table->float('item_total',8,2)->nullable();
                $table->date('added_on_date')->nullable();
                $table->date('updated_on_date')->nullable();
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
        if(Schema::hasTable('sales_order_items')){
            Schema::dropIfExists('sales_order_items');
        }
    }
}
