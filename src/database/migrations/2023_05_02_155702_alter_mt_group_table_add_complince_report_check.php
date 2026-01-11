<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\MtGroup;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->string('covering_login')->after('affiliate_website_id')->nullable();
        });

        $accounts = [
            40006 => [
                'real\JO\Standard-USD',
                'real\JO\STARTERPACK-USD',
                'real\JO\ECN-USD',
                'real\JO\Standard-USD-1:1',
                'real\JO\STARTERPACK-USD',
                'real\JO\Standard-USD',
                'real\JO\ECN-USD',
                'real\JO\Standard0-USD',
                'real\JO\Standard-5-USD',
                'real\JO\Standard-10-USD',
                'real\JO\Zero-USD',
                'real\JO\ECN-USD-532620000',
                'real\JO\ECN-20-USD-532620000',
                'real\JO\Standard-552002000',
                'real\JO\STARTERPACK-USD',
                'real\JO\Standard-USD',
                'real\JO\ECN-USD',
                'real\JO\Standard0-USD',
                'real\JO\Standard-5-USD',
                'real\JO\Standard-10-USD',
                'real\JO\Zero-USD',
                'real\JO\ECN-USD-532620000',
                'real\JO\ECN-20-USD-532620000',
                'real\JO\Standard-USD-Netting',
                'real\JO\Standard-552002000',
                'real\JO\Standard-USD-552003000',
                'real\JO\Retail-USD',
                'real\JO\Retail-USD-552002000',
                'real\JO\Standard-USD-552004000',
                'real\JO\Standard-USD-552006000',
                'real\JO\CPA-USD-552008000',
            ],
            40001 => [
                'real\Standard-USD-JO-B'
            ],
            40003 => [
                'real\JO\Standard-USD-1:1',
            ],
            40007 => [
                'real\CMA\Kenya\Cents-USD',
                'real\CMA\Kenya\Standard-USD',
                'real\CMA\Kenya\ECN-USD',
                'STD-CMA-USD',
                'ECN-CMA-USD',
                'CENTS-CMA-USD',
                'real\CMA\Kenya\Cents-USD',
                'real\CMA\Kenya\Standard-USD',
                'real\CMA\Kenya\ECN-USD',
                'STD-CMA-USD',
                'ECN-CMA-USD',
                'CENTS-CMA-USD',
                'real\CMA\Kenya\Standard-USD-Bonus 300%',
                'real\Africa\Kenya\Standard-USD-572021000',
                'real\Africa\Kenya\ECN-USD-572021000',
                'real\Africa\Kenya\Standard-USD-532643000',
                'real\Africa\Kenya\ECN-USD-532643000',
                'real\Africa\Kenya\Standard-USD-532647000',
                'real\Africa\Kenya\ECN-USD-532647000',
                'real\Africa\Kenya\ECN-USD-532659000',
                'real\Africa\Kenya\ECN-USD-532658000',
                'real\Africa\Kenya\Standard-USD-572022000',
                'real\Africa\Kenya\ECN-USD-572022000',
                'real\Africa\Kenya\Standard-USD-532687000',
                'real\Africa\Kenya\Standard-USD-532699000',
                'real\Africa\Kenya\ECN-USD-532699000',
                'real\Africa\Kenya\ECN-USD-532714000',
                'real\Africa\Kenya\Standard-USD-572026000',
                'real\Africa\Kenya\Standard-USD-572027000',
                'real\Africa\Kenya\Standard-USD-572028000',
                'real\Africa\Kenya\Standard-USD-572029000',
                'real\Africa\Kenya\Standard-USD-572030000',
                'real\Africa\Kenya\Standard-USD-572031000',
                'real\Africa\Kenya\Standard-USD-572032000',
                'real\Africa\Kenya\Standard-USD-572033000',
                'STD-US432526000',
                'ECN-US432526000',
                'STD-US472001000',
                'STD-CMA-Knya',
                'STDPLS-CMA-Knya',
                'PROPLS-CMA-Knya',
                'STD-Global-Knya',
                'STDPLS-GLO-Knya',
                'PROPLS-GLO-Knya',
            ]
        ];

        foreach ($accounts as $account => $groups) {
            MtGroup::query()->whereIn('name', $groups)->update(['covering_login' => $account]);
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
