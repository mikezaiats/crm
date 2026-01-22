<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CreateCompanyTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key')->unique();
            $table->string('type');
            $table->timestamps();
            $table->softDeletes();
        });

        DB::table('company_types')->insert([
            [
                'type' => 'Sole Proprietorship',
                'key' => Str::slug('Sole Proprietorship', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Private company limited by shares',
                'key' => Str::slug('Private company limited by shares', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Limited Liability Company (LLC)',
                'key' => Str::slug('Limited Liability Company', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Public limited company',
                'key' => Str::slug('Public limited company', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Holding company',
                'key' => Str::slug('Holding company', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'General Partnership',
                'key' => Str::slug('General Partnership', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Limited Partnership',
                'key' => Str::slug('Limited Partnership', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Limited Liability Partnership',
                'key' => Str::slug('Limited Liability Partnership', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Corporation',
                'key' => Str::slug('Corporation', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'type' => 'Other',
                'key' => Str::slug('Other', '_'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('company_types');
    }
}
