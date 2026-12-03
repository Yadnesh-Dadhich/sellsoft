<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('inventory_history')) {
            Schema::create('inventory_history', function (Blueprint $table) {
                $table->id();
                $table->integer('product_id')->unsigned()->nullable();
                $table->integer('location_id')->unsigned()->nullable();
                $table->float('order_qty', 8, 2)->nullable();
                $table->float('location_qty', 8, 2)->nullable();
                $table->float('total_qty', 8, 2)->nullable();
                $table->float('unitcost', 8, 2)->nullable();
                $table->integer('userid')->unsigned()->nullable();
                $table->string('record_source')->nullable();
                $table->text('notes')->nullable();
                $table->date('addedondate')->nullable();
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
        Schema::dropIfExists('inventory_history');
    }
}
