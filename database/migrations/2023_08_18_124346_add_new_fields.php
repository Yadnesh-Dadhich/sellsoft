<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('sales_orders')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('sales_orders', 'is_deleted')){
                    $table->tinyInteger('is_deleted')->default('0')->after("added_on_date");
                }
            });
        }
        if (Schema::hasTable('sales_order_items')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('sales_order_items', 'is_deleted')){
                    $table->tinyInteger('is_deleted')->default('0')->after("added_on_date");
                }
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
        Schema::table('sales_orders', function (Blueprint $table) {
            if (Schema::hasColumn('sales_orders', 'is_deleted')){
                Schema::table('sales_orders', function (Blueprint $table) {
                    $table->dropColumn('is_deleted');
                });
            }
        });
        Schema::table('sales_order_items', function (Blueprint $table) {
            if (Schema::hasColumn('sales_order_items', 'is_deleted')){
                Schema::table('sales_order_items', function (Blueprint $table) {
                    $table->dropColumn('is_deleted');
                });
            }
        });
    }
}
