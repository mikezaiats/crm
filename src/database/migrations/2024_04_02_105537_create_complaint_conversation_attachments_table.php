<?php

use App\Models\ComplaintConversationAttachment;
use App\Models\ComplaintConversations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('complaint_conversation_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('complaint_conversation_id');
            $table->foreign('complaint_conversation_id', 'complaint_conversation_attachments_complaint_conversation_id')->references('id')->on('complaint_conversations')->onDelete('cascade')->onUpdate('cascade');
            $table->string('path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $complaint_convs = ComplaintConversations::all();
        foreach ($complaint_convs as $conv) {
            if ($conv->attachment) {
                $new_data = [
                    'complaint_conversation_id' => $conv->id,
                    'path' => $conv->attachment,
                ];
                ComplaintConversationAttachment::create($new_data);
            }
        }

        //delete attachment column from complaint conversation
        Schema::table('complaint_conversations', function ($table) {
            $table->dropColumn('attachment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint_conversation_attachments');
    }
};
