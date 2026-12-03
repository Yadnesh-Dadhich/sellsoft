<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('orders_history')) {
            Schema::create('orders_history', function (Blueprint $table) {
                $table->id();
                $table->integer('order_id')->unsigned()->nullable();
                $table->integer('user_id')->unsigned()->nullable();
                $table->string('user_name')->nullable();
                $table->string('action')->nullable();
                $table->string('type')->nullable();
                $table->string('status')->nullable();
                $table->text('description')->nullable();
                $table->string('related_to')->nullable();
                $table->timestamp('last_modified')->nullable();
                $table->tinyInteger('is_delete')->unsigned()->default(0);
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
        Schema::dropIfExists('orders_history');
    }
}
