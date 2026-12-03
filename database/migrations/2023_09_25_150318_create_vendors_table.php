<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('vendors')) {
            Schema::create('vendors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('opt_email')->nullable();
                $table->string('fax');
                $table->string('account_no');
                $table->string('phone_no');
                $table->string('opt_phone')->nullable();
                $table->string('website');
                $table->text('street');
                $table->string('city');
                $table->string('state');
                $table->string('postal_code');
                $table->string('country');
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
        Schema::dropIfExists('vendors');
    }
}
