<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexColoumAllTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {



        Schema::table('categories', function ($table) {
            if (Schema::hasColumn('categories', 'name') && !Schema::hasIndex('categories', ['name'])) {
                // Use raw SQL to add the index with length
                DB::statement('ALTER TABLE `categories` ADD INDEX categories_name_index (name(191))');
            }
        });

        Schema::table('sub_categories', function ($table) {
            // Check if the 'name' column exists in 'sub_categories' and the index does not exist
            if (Schema::hasColumn('sub_categories', 'name') && !Schema::hasIndex('sub_categories', ['category_id', 'name'])) {
                DB::statement('ALTER TABLE `sub_categories` ADD INDEX sub_categories_category_id_name_index (category_id, name(191))');
            }
        });

        Schema::table('courses', function ($table) {
            // Only add the index if it doesn't already exist
            if (!Schema::hasIndex('courses', ['category_id', 'subcategory_id', 'user_id', 'lang_id'])) {
                $table->index(['category_id', 'subcategory_id', 'user_id', 'lang_id',]);
            }
        });

        Schema::table('coupons', function ($table) {
            if (!Schema::hasIndex('coupons', ['code', 'type', 'category_id', 'subcategory_id'])) {
                $table->index(['code', 'type', 'category_id', 'subcategory_id']);
            }
        });

        Schema::table('question_banks', function ($table) {
            if (!Schema::hasIndex('question_banks', ['category_id', 'sub_category_id', 'user_id'])) {
                $table->index(['category_id', 'sub_category_id', 'user_id']);
            }
        });

        Schema::table('question_groups', function ($table) {
            if (!Schema::hasIndex('question_groups', ['user_id'])) {
                $table->index(['user_id']);
            }
        });




        Schema::table('messages', function ($table) {
            if (!Schema::hasIndex('messages', ['sender_id', 'reciever_id'])) {
                $table->index(['sender_id', 'reciever_id']);
            }
        });


        Schema::table('bank_payment_requests', function ($table) {
            if (!Schema::hasIndex('bank_payment_requests', ['user_id'])) {
                $table->index(['user_id']);
            }
        });

        Schema::table('offline_payments', function ($table) {
            if (!Schema::hasIndex('offline_payments', ['user_id', 'role_id', 'amount'])) {
                $table->index(['user_id', 'role_id', 'amount']);
            }
        });


        Schema::table('payment_methods', function ($table) {
            if (!Schema::hasIndex('payment_methods', ['method', 'active_status'])) {
                $table->index(['method', 'active_status']);
            }
        });

        Schema::table('header_menus', function ($table) {
            if (!Schema::hasIndex('header_menus', ['element_id', 'parent_id'])) {
                $table->index(['element_id', 'parent_id']);
            }
        });



        Schema::table('virtual_classes', function ($table) {
            if (!Schema::hasIndex('virtual_classes', ['category_id', 'sub_category_id', 'type'])) {
                $table->index(['category_id', 'sub_category_id', 'type']);
            }
        });
        Schema::table('blogs', function ($table) {
            if (!Schema::hasIndex('blogs', ['user_id', 'slug'])) {
                $table->index(['user_id', 'slug']);
            }
        });

        Schema::table('themes', function ($table) {
            if (Schema::hasColumn('themes', 'name') && Schema::hasColumn('themes', 'folder_path') && !Schema::hasIndex('themes', ['name', 'folder_path'])) {
                DB::statement('ALTER TABLE `themes` ADD INDEX themes_name_folder_path_index (name(191), folder_path(191))');
            }
        });
        Schema::table('languages', function ($table) {
            if (Schema::hasColumn('languages', 'code') && Schema::hasColumn('languages', 'name') && Schema::hasColumn('languages', 'rtl') && !Schema::hasIndex('languages', ['code', 'name', 'rtl'])) {
                // Corrected: Removed (191) from 'rtl' as it is a tinyint (non-string)
                DB::statement('ALTER TABLE `languages` ADD INDEX languages_code_name_rtl_index (code(191), name(191), rtl)');
            }
        });

        Schema::table('currencies', function ($table) {
            if (Schema::hasColumn('currencies', 'name') && Schema::hasColumn('currencies', 'code') && Schema::hasColumn('currencies', 'symbol') && !Schema::hasIndex('currencies', ['name', 'code', 'symbol'])) {
                DB::statement('ALTER TABLE `currencies` ADD INDEX currencies_name_code_symbol_index (name(191), code(191), symbol(191))');
            }
        });

        Schema::table('date_formats', function ($table) {
            if (!Schema::hasIndex('date_formats', ['format'])) {
                $table->index(['format']);
            }
        });
        Schema::table('spn_cities', function ($table) {
            if (Schema::hasColumn('spn_cities', 'name') && Schema::hasColumn('spn_cities', 'country_id') && !Schema::hasIndex('spn_cities', ['name', 'country_id'])) {
                $table->index(['name', 'country_id']);
            }
        });

        Schema::table('modules', function ($table) {
            if (!Schema::hasIndex('modules', ['name'])) {
                $table->index('name');
            }
        });

        Schema::table('infix_module_managers', function ($table) {
            if (Schema::hasColumn('infix_module_managers', 'name') && Schema::hasColumn('infix_module_managers', 'purchase_code') && !Schema::hasIndex('infix_module_managers', ['name', 'purchase_code'])) {
                DB::statement('ALTER TABLE `infix_module_managers` ADD INDEX infix_module_managers_name_purchase_code_index (name(191), purchase_code(191))');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}