<?php

use App\Models\AppClassification;
use App\Models\AppType;
use App\Models\ClassificationOption;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAppClassificationOptionsTable extends Migration
{
    public function up()
    {
        Schema::create('app_classifications', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();

            $table->unsignedInteger('classification_option_id');
            $table->foreign('classification_option_id')->references('id')->on('classification_options')->cascadeOnUpdate()->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });

        $wholesale_ids = [];
        $retail_ids = [];

        ClassificationOption::updateOrCreate([
            'key' => 'sophisticated',
        ], [
            'display_name' => 'Sophisticated',
            'status' => '1',
        ]);

        $wholesale = ClassificationOption::query()->where('display_name', 'Wholesale')->first();
        if (!$wholesale) {
            $wholesale = ClassificationOption::create([
                'display_name' => 'Wholesale',
                'key' => 'wholesale',
                'status' => '1',
            ]);
        }

        $retail = ClassificationOption::query()->where('display_name', 'Retail')->first();
        if (!$retail) {
            $retail = ClassificationOption::create([
                'display_name' => 'Retail',
                'key' => 'retail',
                'status' => '1',
            ]);
        }

        $agent_type_id = AppType::query()->where('name', 'agent')->value('id');

        if ($wholesale && $retail) {
            // assign wholesale Apps
            $wholesale_apps = DB::select("Select applications.id , parent_app_id from applications
                    JOIN users user on user.application_id = applications.id
                    JOIN roles role on user.role_id = role.id
                    join app_relations on applications.id = app_relations.child_app_id
                    left join applications parent_app on parent_app.id = app_relations.parent_app_id
                    left join app_types on app_types.id = parent_app.app_type_id
                    where parent_app.app_type_id = $agent_type_id and (role.name = 'client' or role.name = 'agent')");

            foreach ($wholesale_apps as $wholesale_app) {
                $wholesale_ids[] = $wholesale_app->id;
            }

            foreach ($wholesale_ids as $app_id) {
                AppClassification::updateOrCreate(
                    ['application_id' => $app_id],
                    ['classification_option_id' => $wholesale->id],
                );
            }

            // assign retail Apps
            $retail_apps = DB::select("Select applications.id , parent_app_id from applications
                    JOIN users user on user.application_id = applications.id
                    JOIN roles role on user.role_id = role.id
                    join app_relations on applications.id = app_relations.child_app_id
                    left join applications parent_app on parent_app.id = app_relations.parent_app_id
                    left join app_types on app_types.id = parent_app.app_type_id
                    where (parent_app.app_type_id != $agent_type_id and (role.name = 'client' or role.name = 'agent'))
                    OR ((role.name = 'client' or role.name = 'agent') and app_relations.parent_app_id IS NULL)");

            foreach ($retail_apps as $retail_app) {
                $retail_ids[] = $retail_app->id;
            }

            foreach ($retail_ids as $app_id) {
                AppClassification::updateOrCreate(
                    ['application_id' => $app_id],
                    ['classification_option_id' => $retail->id],
                );
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('app_classifications');
    }
}
