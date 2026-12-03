<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesorderPaymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('salesorder_payment')) {
            Schema::create('salesorder_payment', function (Blueprint $table) {
                $table->id();
                $table->integer('sales_order_id')->unsigned();
                $table->date('payment_recieved_date')->nullable();
                $table->float('amount')->unsigned();
                $table->string('payment_method')->nullable();
                $table->tinyInteger('is_deleted')->default('0');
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
        Schema::dropIfExists('salesorder_payment');
    }
}
