<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('quotation')) {
            Schema::create('quotation', function (Blueprint $table) {
                $table->id();
                $table->string('subject')->nullable();
                $table->string('potential_name')->nullable();
                $table->string('quote_stage')->nullable();
                $table->bigInteger('customer_no')->unsigned()->nullable();
                $table->date('valid_till')->nullable();
                $table->bigInteger('contact_id')->unsigned()->nullable();
                $table->string('team')->nullable();
                $table->bigInteger('assigned_to_user_id')->unsigned()->nullable();
                $table->bigInteger('pricebook_id')->unsigned()->nullable();
                $table->bigInteger('sales_order_id')->unsigned()->nullable();
                $table->string('sales_rep')->nullable();
                $table->bigInteger('location_id')->unsigned()->nullable();
                $table->bigInteger('carrier')->unsigned()->nullable();
                $table->bigInteger('shipping_method')->unsigned()->nullable();
                $table->string('bill_to')->nullable();
                $table->string('billing_street')->nullable();
                $table->string('billing_city')->nullable();
                $table->string('billing_state')->nullable();
                $table->string('billing_zip')->nullable();
                $table->string('billing_country')->nullable();
                $table->string('ship_to')->nullable();
                $table->string('shipping_street')->nullable();
                $table->string('shipping_city')->nullable();
                $table->string('shipping_state')->nullable();
                $table->string('shipping_zip')->nullable();
                $table->string('shipping_country')->nullable();
                $table->float('discount')->nullable();
                $table->float('discount_percent')->nullable();
                $table->float('sub_total')->nullable();
                $table->float('shipping_cost')->nullable();
                $table->float('c_gst')->nullable();
                $table->float('s_gst')->nullable();
                $table->float('grand_total')->nullable();
                $table->text('terms_and_conditions')->nullable();
                $table->text('description')->nullable();
                $table->bigInteger('added_by_user_id')->unsigned()->nullable();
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
        Schema::dropIfExists('quotation');
    }
}
