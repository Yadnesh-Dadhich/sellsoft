<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColInCategoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(Schema::hasTable('category')){
        Schema::table('category', function (Blueprint $table) {
            if(!Schema::hasColumn('category','description')){
                $table->text('description')->after("name");
            }
            if(!Schema::hasColumn('category','image_path')){
                $table->string('image_path')->after("description");
            }
            if(!Schema::hasColumn('category','is_parent')){
                $table->tinyInteger('is_parent')->default('0')->after("is_active");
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
        if(Schema::hasTable('category')){
            Schema::table('category', function (Blueprint $table) {
                if(Schema::hasColumn('category','description')){
                    $table->dropColumn('description');
                }
                if(Schema::hasColumn('category','image_path')){
                    $table->dropColumn('image_path');
                }
                if(Schema::hasColumn('category','is_parent')){
                    $table->dropColumn('is_parent');
                }
            });
        }

    }
}
