<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableColumsToNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('item_masters')) {  // changing the columns in item masters table
            Schema::table('item_masters', function (Blueprint $table) {
                if (Schema::hasColumn('item_masters', 'sales_start_date')) {
                    $table->date('sales_start_date')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'sales_end_date')) {
                    $table->date('sales_end_date')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'support_start_date')) {
                    $table->date('support_start_date')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'support_expiry_date')) {
                    $table->date('support_expiry_date')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'contact_name')) {
                    $table->integer('contact_name')->unsigned()->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'website')) {
                    $table->string('website')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'manufacturer')) {
                    $table->integer('manufacturer')->unsigned()->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'part_no')) {
                    $table->string('part_no')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'vendor')) {
                    $table->integer('vendor')->unsigned()->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'product_type')) {
                    $table->string('product_type')->default('basic')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'unit_cost')) {
                    $table->float('unit_cost')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'usage_unit')) {
                    $table->string('usage_unit')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'qty_unit')) {
                    $table->integer('qty_unit')->unsigned()->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'ASIN')) {
                    $table->string('ASIN')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'FNSKU')) {
                    $table->string('FNSKU')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'volume')) {
                    $table->float('volume')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'length')) {
                    $table->float('length')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'width')) {
                    $table->float('width')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'height')) {
                    $table->float('height')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'weight_minor')) {
                    $table->float('weight_minor')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'weight_major')) {
                    $table->float('weight_major')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'shipping_cost')) {
                    $table->float('shipping_cost')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'product_image')) {
                    $table->string('product_image')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'product_description')) {
                    $table->text('product_description')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'SEO_description')) {
                    $table->text('SEO_description')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'SEO_keywords')) {
                    $table->string('SEO_keywords')->nullable()->change();
                }
                if (Schema::hasColumn('item_masters', 'SEO_title')) {
                    $table->string('SEO_title')->nullable()->change();
                }
            });
        }

        if (Schema::hasTable('category')) { // changes in the category table columns
            Schema::table('category', function (Blueprint $table) {
                if (Schema::hasColumn('category', 'description')) {
                    $table->text('description')->after("name")->nullable()->change();
                }
                if (Schema::hasColumn('category', 'image_path')) {
                    $table->string('image_path')->after("description")->nullable()->change();
                }
            });
        }
        if (Schema::hasTable('vendors')) { // changes in the vendors table columns
            Schema::table('vendors', function (Blueprint $table) {
                if (Schema::hasColumn('vendors', 'name')) {
                    $table->string('name')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'email')) {
                    $table->string('email')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'fax')) {
                    $table->string('fax')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'account_no')) {
                    $table->string('account_no')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'phone_no')) {
                    $table->string('phone_no')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'website')) {
                    $table->string('website')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'street')) {
                    $table->text('street')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'city')) {
                    $table->string('city')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'state')) {
                    $table->string('state')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'postal_code')) {
                    $table->string('postal_code')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'country')) {
                    $table->string('country')->nullable()->change();
                }
                if (Schema::hasColumn('vendors', 'description')) {
                    $table->text('description')->nullable()->change();
                }
            });
        }
        if (Schema::hasTable('contacts')) {
            Schema::table('contacts', function (Blueprint $table) {
                if (Schema::hasColumn('contacts', 'first_name')) {
                    $table->string('first_name')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'last_name')) {
                    $table->string('last_name')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'office_phone')) {
                    $table->string('office_phone')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'mobile_no')) {
                    $table->string('mobile_no')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'home_phone')) {
                    $table->string('home_phone')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'phone')) {
                    $table->string('phone')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'fax')) {
                    $table->string('fax')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'vendor_name')) {
                    $table->integer('vendor_name')->unsigned()->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'title')) {
                    $table->string('title')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'email')) {
                    $table->string('email')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'birth_date')) {
                    $table->date('birth_date')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'billing_street')) {
                    $table->text('billing_street')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'billing_city')) {
                    $table->string('billing_city')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'billing_state')) {
                    $table->string('billing_state')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'billing_zip')) {
                    $table->string('billing_zip')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'billing_country')) {
                    $table->string('billing_country')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'shipping_street')) {
                    $table->text('shipping_street')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'shipping_city')) {
                    $table->string('shipping_city')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'shipping_state')) {
                    $table->string('shipping_state')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'shipping_zip')) {
                    $table->string('shipping_zip')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'shipping_country')) {
                    $table->string('shipping_country')->nullable()->change();
                }
                if (Schema::hasColumn('contacts', 'description')) {
                    $table->text('description')->nullable()->change();
                }
            });
        }
        if (Schema::hasTable('manufacturers')) {
            Schema::table('manufacturers', function (Blueprint $table) {
                if (Schema::hasColumn('manufacturers', 'name')) {
                    $table->string('name')->nullable()->change();
                }
                if (Schema::hasColumn('manufacturers', 'description')) {
                    $table->text('description')->nullable()->change();
                }
                if (Schema::hasColumn('manufacturers', 'url')) {
                    $table->string('url')->nullable()->change();
                }
                if (Schema::hasColumn('manufacturers', 'image_name')) {
                    $table->string('image_name')->nullable()->change();
                }
                if (Schema::hasColumn('manufacturers', 'SEO_title')) {
                    $table->string('SEO_title')->nullable()->change();
                }
                if (Schema::hasColumn('manufacturers', 'SEO_description')) {
                    $table->text('SEO_description')->nullable()->change();
                }
                if (Schema::hasColumn('manufacturers', 'SEO_keywords')) {
                    $table->string('SEO_keywords')->nullable()->change();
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
        // Schema::table('nullable', function (Blueprint $table) {
        //     //
        // });
    }
}
