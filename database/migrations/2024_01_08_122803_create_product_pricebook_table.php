<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductPricebookTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if ('product_pricebook') {
            Schema::create('product_pricebook', function (Blueprint $table) {
                $table->id();
                $table->integer('pricebook_id')->unsigned();
                $table->integer('product_id')->unsigned();
                $table->float('listprice', 10, 2)->nullable();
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
        Schema::dropIfExists('product_pricebook');
    }
}
