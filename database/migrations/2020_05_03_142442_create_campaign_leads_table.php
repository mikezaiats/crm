<?php

use App\Models\CampaignLead;
use App\Models\ContactRequest;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campaign_leads', function (Blueprint $table) {
            $table->increments('id');
            $table->string('campaign_name');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('city')->nullable();
            $table->ipAddress('ip_address');
            $table->unsignedInteger('referral_id')->nullable();
            $table->foreign('referral_id')->references('id')->on('referrals')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // migrate data from the contact request table to the camp table
        $camp_data = ContactRequest::whereIn('comment', [
            'ib-campaign',
            'dubai campaign',
            'iraq-campaign',
            'iraq campaign',
            'pakistan-campaign',
        ])->get();

        foreach ($camp_data as $lead) {
            CampaignLead::create([
                'campaign_name' => str_replace('-', ' ', $lead->comment),
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'city' => $lead->city,
                'ip_address' => $lead->ip_address,
                'referral_id' => $lead->referral_id,
            ]);
            $lead->forceDelete();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('campaign_leads');
    }
}
