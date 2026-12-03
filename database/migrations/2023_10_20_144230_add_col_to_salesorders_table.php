<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColToSalesordersTable extends Migration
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
                if (!Schema::hasColumn('sales_orders', 'billing_street')) {
                    $table->text('billing_street')->nullable()->after('added_by_user_id');
                }
                if (!Schema::hasColumn('sales_orders', 'billing_city')) {
                    $table->string('billing_city')->nullable()->after('billing_street');
                }
                if (!Schema::hasColumn('sales_orders', 'billing_state')) {
                    $table->string('billing_state')->nullable()->after('billing_city');
                }
                if (!Schema::hasColumn('sales_orders', 'billing_zip')) {
                    $table->string('billing_zip')->nullable()->after('billing_state');
                }
                if (!Schema::hasColumn('sales_orders', 'billing_country')) {
                    $table->string('billing_country')->nullable()->after('billing_zip');
                }
                if (!Schema::hasColumn('sales_orders', 'shipping_street')) {
                    $table->text('shipping_street')->nullable()->after('billing_country');
                }
                if (!Schema::hasColumn('sales_orders', 'shipping_city')) {
                    $table->string('shipping_city')->nullable()->after('shipping_street');
                }
                if (!Schema::hasColumn('sales_orders', 'shipping_state')) {
                    $table->string('shipping_state')->nullable()->after('shipping_city');
                }
                if (!Schema::hasColumn('sales_orders', 'shipping_zip')) {
                    $table->string('shipping_zip')->nullable()->after('shipping_state');
                }
                if (!Schema::hasColumn('sales_orders', 'shipping_country')) {
                    $table->string('shipping_country')->nullable()->after('shipping_zip');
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
        if (Schema::hasTable('sales_orders')) {
            Schema::table('sales_orders', function (Blueprint $table) {
                if (Schema::hasColumn('sales_orders', 'billing_street')) {
                    $table->dropColumn('billing_street');
                }
                if (Schema::hasColumn('sales_orders', 'billing_city')) {
                    $table->dropColumn('billing_city');
                }
                if (Schema::hasColumn('sales_orders', 'billing_state')) {
                    $table->dropColumn('billing_state');
                }
                if (Schema::hasColumn('sales_orders', 'billing_zip')) {
                    $table->dropColumn('billing_zip');
                }
                if (Schema::hasColumn('sales_orders', 'billing_country')) {
                    $table->dropColumn('billing_country');
                }
                if (Schema::hasColumn('sales_orders', 'shipping_street')) {
                    $table->dropColumn('shipping_street');
                }
                if (Schema::hasColumn('sales_orders', 'shipping_city')) {
                    $table->dropColumn('shipping_city');
                }
                if (Schema::hasColumn('sales_orders', 'shipping_state')) {
                    $table->dropColumn('shipping_state');
                }
                if (Schema::hasColumn('sales_orders', 'shipping_zip')) {
                    $table->dropColumn('shipping_zip');
                }
                if (Schema::hasColumn('sales_orders', 'shipping_country')) {
                    $table->dropColumn('shipping_country');
                }
            });
        }
    }
}
