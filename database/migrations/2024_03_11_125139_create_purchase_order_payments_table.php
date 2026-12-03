<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('purchase_order_payments')) {
            Schema::create('purchase_order_payments', function (Blueprint $table) {
                $table->id();
                $table->integer('purchase_order_id')->unsigned();
                $table->date('payment_recieved_date')->nullable();
                $table->float('amount')->unsigned();
                $table->string('payment_method')->nullable();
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
        Schema::dropIfExists('purchase_order_payments');
    }
}
