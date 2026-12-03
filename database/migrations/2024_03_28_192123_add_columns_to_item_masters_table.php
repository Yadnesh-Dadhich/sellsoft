<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToItemMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('item_masters')) {
            Schema::table('item_masters', function (Blueprint $table) {
                if (!Schema::hasColumn('item_masters', 'cgst_percent')) {
                    $table->float('cgst_percent', 8, 2)->unsigned()->nullable()->after("product_type");
                }
                if (!Schema::hasColumn('item_masters', 'sgst_percent')) {
                    $table->float('sgst_percent', 8, 2)->unsigned()->nullable()->after("cgst_percent");
                }
                if (!Schema::hasColumn('item_masters', 'hsn_no')) {
                    $table->string('hsn_no')->nullable()->after("part_no");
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
        if (Schema::hasColumn('item_masters', 'cgst_percent')) {
            Schema::table('item_masters', function (Blueprint $table) {
                $table->dropColumn('cgst_percent');
            });
        }
        if (Schema::hasColumn('item_masters', 'sgst_percent')) {
            Schema::table('item_masters', function (Blueprint $table) {
                $table->dropColumn('sgst_percent');
            });
        }
        if (Schema::hasColumn('item_masters', 'hsn_no')) {
            Schema::table('item_masters', function (Blueprint $table) {
                $table->dropColumn('hsn_no');
            });
        }
    }
}
