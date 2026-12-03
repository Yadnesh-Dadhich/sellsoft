<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentItemIdColumnToSalesAndPurchaseOrderItemsTable extends Migration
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
                if (!Schema::hasColumn('sales_order_items', 'parent_item_id')) {
                    $table->integer('parent_item_id')->unsigned()->nullable()->after("item_id");
                }
            });
        }

        if (Schema::hasTable('purchase_order_items')) {
            Schema::table('purchase_order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('purchase_order_items', 'parent_item_id')) {
                    $table->integer('parent_item_id')->unsigned()->nullable()->after("item_id");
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
        if (Schema::hasColumn('sales_order_items', 'parent_item_id')) {
            Schema::table('sales_order_items', function (Blueprint $table) {
                $table->dropColumn('parent_item_id');
            });
        }

        if (Schema::hasColumn('purchase_order_items', 'parent_item_id')) {
            Schema::table('purchase_order_items', function (Blueprint $table) {
                $table->dropColumn('parent_item_id');
            });
        }
    }
}
