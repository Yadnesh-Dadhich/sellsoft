<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColToProductPricebookTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('product_pricebook')) {
            if (!Schema::hasColumn('product_pricebook', 'unit_cost')) {
                Schema::table('product_pricebook', function (Blueprint $table) {
                    $table->float('unit_cost',8,2)->default(0)->nullable()->after('product_id');
                });
            }
            if (!Schema::hasColumn('product_pricebook', 'is_delete')) {
                Schema::table('product_pricebook', function (Blueprint $table) {
                    $table->tinyInteger('is_delete')->default(0)->nullable()->after('listprice');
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
        if (Schema::hasColumn('product_pricebook', 'unit_cost')) {
            Schema::table('product_pricebook', function (Blueprint $table) {
                $table->dropColumn('unit_cost');
            });
        }
        if (Schema::hasColumn('product_pricebook', 'is_delete')) {
            Schema::table('product_pricebook', function (Blueprint $table) {
                $table->dropColumn('is_delete');
            });
        }
    }
}
