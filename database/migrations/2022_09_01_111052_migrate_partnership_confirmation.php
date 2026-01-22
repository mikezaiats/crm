<?php

use App\Models\Role;
use App\Models\User;
use App\Models\UserTermConfirmation;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $partner_ids = User::query()->whereHas('application', function ($u) {
            $u->whereHas('appType', function ($t) {
                $t->whereIn('name', Role::$agent_roles);
            })->where('approved', '1');
        })->pluck('id')->toArray();

        foreach ($partner_ids as $id) {
            UserTermConfirmation::query()->updateOrCreate([
                'user_id' => $id,
            ], [
                'ip_address' => '127.0.0.1',
            ]);
        }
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
