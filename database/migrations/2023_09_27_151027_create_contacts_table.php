<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                // Personal Info Fields
                $table->string('first_name');
                $table->string('last_name');
                $table->string('office_phone');
                $table->string('mobile_no');
                $table->string('home_phone');
                $table->string('phone');
                $table->string('fax');
                $table->integer('vendor_name')->unsigned();
                $table->string('title');
                $table->string('email');
                $table->date('birth_date');
                // Billing Info Fields
                $table->text('billing_street');
                $table->string('billing_city');
                $table->string('billing_state');
                $table->string('billing_zip');
                $table->string('billing_country');
                // Shipping Info Fields
                $table->text('shipping_street');
                $table->string('shipping_city');
                $table->string('shipping_state');
                $table->string('shipping_zip');
                $table->string('shipping_country');
                $table->text('description');
                $table->tinyInteger('is_delete')->default('0');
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
        Schema::dropIfExists('contacts');
    }
}
