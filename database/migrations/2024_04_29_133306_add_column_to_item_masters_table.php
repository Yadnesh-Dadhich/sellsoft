<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToItemMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('item_masters')) {
            if (!Schema::hasColumn('item_masters', 'matrix_details')) {
                Schema::table('item_masters', function (Blueprint $table) {
                    $table->text('matrix_details')->nullable()->after('product_description');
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
        if (Schema::hasColumn('item_masters', 'matrix_details')) {
            Schema::table('item_masters', function (Blueprint $table) {
                $table->dropColumn('matrix_details');
            });
        }
    }
}
