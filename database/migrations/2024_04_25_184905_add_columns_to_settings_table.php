<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('settings')) {
            Schema::table('settings', function (Blueprint $table) {
                if (!Schema::hasColumn('settings', 'auto_generate_barcode')) {
                    $table->tinyInteger('auto_generate_barcode')->unsigned()->nullable()->default(1);
                }
                if (!Schema::hasColumn('settings', 'auto_generate_product_code')) {
                    $table->tinyInteger('auto_generate_product_code')->unsigned()->nullable()->default(1);
                }
                if (!Schema::hasColumn('settings', 'product_code')) {
                    $table->integer('product_code')->unsigned()->nullable()->default(1);
                }
                if (!Schema::hasColumn('settings', 'product_barcode')) {
                    $table->integer('product_barcode')->unsigned()->nullable()->default(1);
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
        if (Schema::hasColumn('settings', 'auto_generate_barcode')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('auto_generate_barcode');
            });
        }
        if (Schema::hasColumn('settings', 'auto_generate_product_code')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('auto_generate_product_code');
            });
        }
        if (Schema::hasColumn('settings', 'product_code')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('product_code');
            });
        }
        if (Schema::hasColumn('settings', 'product_barcode')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('product_barcode');
            });
        }
    }
}
