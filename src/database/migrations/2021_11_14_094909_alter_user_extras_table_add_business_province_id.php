<?php

use App\Models\UserExtra;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserExtrasTableAddBusinessProvinceId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->unsignedInteger('business_province_id')->nullable()->after('business_country_id');
            $table->foreign('business_province_id')->references('id')->on('provinces')->onUpdate('cascade')->onDelete('cascade');
        });

        // state_id
        $provinces_mapping = [
            '112' => '101',
            '168' => '140',
            '169' => '141',
            '212' => '179',
            '234' => '198',
            '246' => '210',
            '266' => '212',
            '269' => '208',
            '271' => '211',
            '273' => '206',
            '275' => '209',
            '664' => '703',
            '1054' => '1153',
            '1065' => '1153',
            '1076' => '2973',
            '1734' => '1700',
            '1977' => '1935',
            '1978' => '1937',
            '1979' => '1932',
            '1980' => '1938',
            '1982' => '1930',
            '1983' => '1931',
            '1984' => '1933',
            '1985' => '1928',
            '1986' => '1934',
            '2505' => '2733',
            '2928' => '3215',
            '3703' => '4091',
            '3798' => '4315',
        ];
        $users_extra = UserExtra::query()->whereNotNull('state_id')->get();
        foreach ($users_extra as $user) {
            if (isset($provinces_mapping[$user->state_id])) {
                $user->province_id = $provinces_mapping[$user->state_id];
                $user->save();
            }
        }

        //business_city
        $business_city_mapping = [
            '54' => '33',
            '298' => '290',
            '1730' => '1691',
            '1978' => '1937',
            '1979' => '1932',
            '1983' => '1931',
            '1984' => '1933',
        ];

        $users_extra = UserExtra::query()->whereNotNull('business_city')->get();
        foreach ($users_extra as $user) {
            if (isset($business_city_mapping[$user->business_city])) {
                $user->business_province_id = $business_city_mapping[$user->business_city];
                $user->save();
            }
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
}
