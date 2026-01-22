<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\OfferTerm;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offer_terms', function (Blueprint $table) {
            $table->smallInteger('status')->after('text')->default(0);
        });

        OfferTerm::query()->create([
            'name' => 'Default Terms & Conditions',
            'text' => '<ul><li><p data-renderer-start-pos="14">This document is considered a part of the IB agreement and cannot be treated separately.</p></li><li><p data-renderer-start-pos="106">Any instrument that is not included in the IB rebates is not subject to INGOT rebates.</p></li><li><p data-renderer-start-pos="196">INGOT Brokers reserves the right to adjust all spreads, swaps, margins, and commissions without prior notice.</p></li><li><p data-renderer-start-pos="309">Clients must be informed by the IB of all added markups and commissions charged by the IB.</p></li><li><p data-renderer-start-pos="403">The IB rebate will only be applied when the number of active clients exceeds 3.</p></li><li><p data-renderer-start-pos="486">Rebates from markups are only %80 of the markup value and cannot exceed USD 20/lot on any instruments. The total of commissions and rebates must not exceed USD 30/lot.</p></li><li><p data-renderer-start-pos="657">All mentioned fees are in USD.</p></li><li><p data-renderer-start-pos="691">IB commissions and Rebates will not be considered for trades that are opened and closed or hedged within three (3) minutes.</p></li></ul>',
            'status' => 1,
        ]);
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
