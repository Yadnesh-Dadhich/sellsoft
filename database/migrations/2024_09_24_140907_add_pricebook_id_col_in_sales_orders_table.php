<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPricebookIdColInSalesOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('sales_orders')) {
            if (!Schema::hasColumn('sales_orders', 'pricebook_id')) {
                Schema::table('sales_orders', function (Blueprint $table) {
                    $table->bigInteger('pricebook_id')->nullable()->after('shipping_method');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('sales_orders', 'pricebook_id')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                $table->dropColumn('pricebook_id');
            });
        }
    }
}
