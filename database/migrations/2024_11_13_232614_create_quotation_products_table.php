<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        if (!Schema::hasTable('quotation_products')) {
            Schema::create('quotation_products', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('quotation_id')->unsigned()->nullable();
                $table->bigInteger('item_id')->unsigned()->nullable();
                $table->bigInteger('parent_item_id')->unsigned()->nullable();
                $table->integer('order_qty')->nullable();
                $table->float('item_price')->nullable();
                $table->float('cgst')->nullable();
                $table->float('sgst')->nullable();
                $table->float('item_discount')->nullable();
                $table->float('item_total')->nullable();
                $table->tinyInteger('is_deleted')->default(0)->nullable();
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
        Schema::dropIfExists('quotation_products');
    }
}
