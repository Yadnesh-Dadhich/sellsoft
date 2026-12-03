<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToSalesOrdersTable extends Migration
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
                if (!Schema::hasColumn('sales_orders', 'carrier')) {
                    $table->integer('carrier')->unsigned()->nullable()->after("location_id");
                }
                if (!Schema::hasColumn('sales_orders', 'shipping_method')) {
                    $table->integer('shipping_method')->unsigned()->nullable()->after("carrier");
                }
                if (!Schema::hasColumn('sales_orders', 'shipping_date')) {
                    $table->date('shipping_date')->nullable()->after("shipping_method");
                }
                if (!Schema::hasColumn('sales_orders', 'tracking_number')) {
                    $table->string('tracking_number')->nullable()->after("shipping_date");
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
        if (Schema::hasColumn('sales_orders', 'carrier')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                $table->dropColumn('carrier');
            });
        }

        if (Schema::hasColumn('sales_orders', 'shipping_method')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                $table->dropColumn('shipping_method');
            });
        }

        if (Schema::hasColumn('sales_orders', 'shipping_date')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                $table->dropColumn('shipping_date');
            });
        }

        if (Schema::hasColumn('sales_orders', 'tracking_number')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                $table->dropColumn('tracking_number');
            });
        }
    }
}
