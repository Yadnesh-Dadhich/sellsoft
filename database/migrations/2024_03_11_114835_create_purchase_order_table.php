<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('purchase_order')) {
            Schema::create('purchase_order', function (Blueprint $table) {
                $table->id();
                $table->string('subject')->nullable();
                $table->integer('vendor_name')->unsigned()->nullable();
                $table->string('requisition_no')->nullable();
                $table->integer('contact_name')->unsigned()->nullable();
                $table->string('phone')->nullable();
                $table->date('due_date')->nullable();
                $table->string('fax')->nullable();
                $table->string('Carrier')->nullable();
                $table->string('ship_method')->nullable();
                $table->integer('deliver_to_location')->nullable();
                $table->integer('assigned_to')->nullable();
                $table->string('status')->nullable();
                $table->integer('related_so_number')->unsigned()->nullable();
                $table->string('billto')->nullable();
                $table->string('billing_street')->nullable();
                $table->string('billing_city')->nullable();
                $table->string('billing_state')->nullable();
                $table->string('billing_zip')->nullable();
                $table->string('billing_country')->nullable();
                $table->string('deliver_to')->nullable();
                $table->string('shipping_street')->nullable();
                $table->string('shipping_city')->nullable();
                $table->string('shipping_state')->nullable();
                $table->string('shipping_zip')->nullable();
                $table->string('shipping_country')->nullable();
                $table->text('terms_and_conditions')->nullable();
                $table->text('description')->nullable();
                $table->float('discount', 8, 2)->nullable();
                $table->float('discount_percent', 8, 2)->nullable();
                $table->float('sub_total', 8, 2)->nullable();
                $table->float('shipping_cost', 8, 2)->nullable();
                $table->float('c_gst', 8, 2)->nullable();
                $table->float('s_gst', 8, 2)->nullable();
                $table->float('grand_total', 8, 2)->nullable();
                $table->float('amount_received', 8, 2)->nullable();
                $table->float('balance_due', 8, 2)->nullable();
                $table->float('change_due', 8, 2)->nullable();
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
        Schema::dropIfExists('purchase_order');
    }
}
