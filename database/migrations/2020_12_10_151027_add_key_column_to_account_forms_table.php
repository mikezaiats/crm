<?php

use App\Models\AccountForm;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AddKeyColumnToAccountFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_forms', function (Blueprint $table) {
            $table->string('key')->after('account_form_category_id');
        });

        $forms = AccountForm::get();
        foreach ($forms as $p) {
            $p->key = Str::slug($p->name);
            $p->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_forms', function (Blueprint $table) {
        });
    }
}
