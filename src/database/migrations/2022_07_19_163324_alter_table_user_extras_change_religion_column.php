<?php

use App\Models\UserExtra;
use Doctrine\DBAL\Types\StringType;
use Doctrine\DBAL\Types\Type;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Type::hasType('enum')) {
            Type::addType('enum', StringType::class);
        }

        DB::getDoctrineSchemaManager()->getDatabasePlatform()->registerDoctrineTypeMapping('enum', 'string');

        Schema::table('user_extras', function (Blueprint $table) {
            $table->string('religion')->nullable()->change();
        });

        UserExtra::query()->whereIn('religion', ['islamic', 'jesus'])->get()->each(function ($user) {
            if ($user->religion == 'islamic') {
                $user->religion = 'islam';
            } else {
                $user->religion = 'christian';
            }
            $user->save();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
