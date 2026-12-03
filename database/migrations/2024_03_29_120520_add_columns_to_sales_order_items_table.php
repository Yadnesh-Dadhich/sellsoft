<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToSalesOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('sales_order_items')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('sales_order_items', 'cgst')) {
                    $table->float('cgst',8,2)->unsigned()->nullable()->after("item_price");
                }
                if (!Schema::hasColumn('sales_order_items', 'sgst')) {
                    $table->float('sgst',8,2)->unsigned()->nullable()->after("cgst");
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
        if (Schema::hasColumn('sales_order_items', 'cgst')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                $table->dropColumn('cgst');
            });
        }
        if (Schema::hasColumn('sales_order_items', 'sgst')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                $table->dropColumn('sgst');
            });
        }
    }
}
