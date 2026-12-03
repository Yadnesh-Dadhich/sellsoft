<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('item_masters')){
            Schema::create('item_masters', function (Blueprint $table) {
                $table->id();
                $table->string('item_code',500)->nullable();
                $table->string('item_name',500)->nullable();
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
        if(Schema::hasTable('item_masters')){
            Schema::dropIfExists('item_masters');
        }
    }
}
