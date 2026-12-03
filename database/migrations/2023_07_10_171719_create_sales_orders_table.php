<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('sales_orders')){
            Schema::create('sales_orders', function (Blueprint $table) {
                $table->id();
                $table->integer('customer_id')->nullable();
                $table->integer('added_by_user_id')->nullable();
                $table->float('discount',8,2)->nullable();
                $table->float('discount_percent',8,2)->nullable();
                $table->float('sub_total',8,2)->nullable();
                $table->float('shipping_cost',8,2)->nullable();
                $table->float('c_gst',8,2)->nullable();
                $table->float('s_gst',8,2)->nullable();
                $table->float('grand_total',8,2)->nullable();
                $table->float('amount_received',8,2)->nullable();
                $table->float('cash_received',8,2)->nullable();
                $table->float('balance_due',8,2)->nullable();
                $table->string('change_due')->nullable();
                $table->string('order_status')->nullable();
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
        if(Schema::hasTable('sales_orders')){
            Schema::dropIfExists('sales_orders');
        }
    }
}
