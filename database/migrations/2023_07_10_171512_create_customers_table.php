<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('customers')){
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('first_name',200)->nullable();
                $table->string('last_name',200)->nullable();
                $table->string('country')->nullable();
                $table->string('state')->nullable();
                $table->string('address_line_1',300)->nullable();
                $table->string('address_line_2',300)->nullable();
                $table->string('contact_no')->nullable();
                $table->string('email')->nullable();
                $table->tinyInteger('is_deleted')->default('0');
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
        if(Schema::hasTable('customers')){
            Schema::dropIfExists('customers');
        }
    }
}
