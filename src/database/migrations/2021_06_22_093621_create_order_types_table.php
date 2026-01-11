<?php

use App\Models\OrderType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CreateOrderTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key')->index();
            $table->string('name');
            $table->enum('cancelable', ['0', '1'])->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        $orders = [
            'Application Verification',
            'Complete I.B. Offer',
            'Open a Demo Account',
            'Open a Real Account',
            'Update Profile Information',
            'Update Profile Documents',
            'Update Account Leverage',
            'Update Profile Address',
            'Join Partnership Program',
            'Request New Instrument',
            'Request New Report',
            'Request Open MAM PAMM Account',
            'Request MAM Attach',
            'Request MAM Detach',
        ];

        foreach ($orders as $order) {
            OrderType::create(
                [
                    'key' => Str::slug($order, '_'),
                    'name' => $order,
                ]
            );
        }

        DB::statement("UPDATE `orders` SET `order` = 'Complete I.B. Offer' where `order` = 'I.B. Complete Offer'");
        DB::statement("UPDATE `orders` SET `order` = 'Update Profile Information' where `order` = 'Edit Personal Information'");
        DB::statement("UPDATE `orders` SET `order` = 'Application Verification' where `order` = 'Complete Account'");
        DB::statement("UPDATE `orders` SET `order` = 'Application Verification' where `order` = 'Complete I.B. Information'");
        DB::statement('UPDATE `orders` INNER JOIN order_types ON orders.order = order_types.name SET orders.order = order_types.id');

        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('order', 'order_type_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('order_type_id')->change();
            $table->foreign('order_type_id')->references('id')->on('order_types')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_types');
    }
}
