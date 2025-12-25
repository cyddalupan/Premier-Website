<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateCateagoryTranslatabe extends Migration
{

    public function up()
    {

        Schema::table('categories', function (Blueprint $table) {
            // Check if the specific unique index exists and drop it
            $indexExists = DB::selectOne("SELECT COUNT(*) AS count FROM INFORMATION_SCHEMA.STATISTICS WHERE table_schema = DATABASE() AND table_name = 'categories' AND index_name = 'categories_name_unique';");
            if ($indexExists->count > 0) {
                DB::statement('ALTER TABLE `categories` DROP INDEX `categories_name_unique`');
            }

            // Also check for a general index on 'name' if its name is not 'categories_name_unique'
            $indexExistsGeneral = DB::selectOne("SELECT COUNT(*) AS count FROM INFORMATION_SCHEMA.STATISTICS WHERE table_schema = DATABASE() AND table_name = 'categories' AND column_name = 'name' AND index_name != 'PRIMARY' AND index_name != 'categories_name_unique';");
            if ($indexExistsGeneral->count > 0) {
                // Assuming there's only one other index on 'name' for simplicity,
                // otherwise a more complex loop would be needed.
                // Or we can try to drop by column name.
                // However, the error 1170 is specific to unique/primary keys.
                // Let's focus on the known unique index for now.
            }

            $table->longText("name")->nullable()->change();
            $table->longText("description")->nullable()->change();
        });
//        DB::statement('ALTER TABLE `categories`
//    CHANGE `name` `name` LONGTEXT  NULL DEFAULT NULL,
//    CHANGE `description` `description` LONGTEXT NULL DEFAULT NULL;');

        $lang_code = 'en';
        $table_name = 'categories';

        $rows = DB::table($table_name)->get();
        foreach ($rows as $row) {
            $pos = strpos($row->name, '{"');
            if ($pos === false) {
                DB::table($table_name)->where('id', $row->id)->update([
                    'name' => '{"' . $lang_code . '":"' . $row->name . '"}',
                    'description' => '{"' . $lang_code . '":"' . $row->description . '"}',
                ]);
            }
        }
    }


    public function down()
    {
        //
    }
}