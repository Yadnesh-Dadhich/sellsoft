<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColParentCategoryIdToCategoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('category')) {
            Schema::table('category', function (Blueprint $table) {
                if (!Schema::hasColumn('category', 'parent_category_id')) {
                    $table->integer('parent_category_id')->default('0')->after('is_parent');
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
        if (Schema::hasTable('category')) {
            Schema::table('category', function (Blueprint $table) {
                if (Schema::hasColumn('category', 'parent_category_id')) {
                    $table->dropColumn('parent_category_id');
                }
            });
        }
    }
}
