<?php

use App\Models\TicketConversationAttachment;
use App\Models\TicketConversation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketConversationAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //create ticket conversation attachments table
        Schema::create('ticket_conversation_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ticket_conversation_id');
            $table->foreign('ticket_conversation_id')->references('id')->on('ticket_conversations')->onDelete('cascade')->onUpdate('cascade');
            $table->string('path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        //migrate attachment column from ticket conversation
        $ticket_convs = TicketConversation::all();
        foreach ($ticket_convs as $conv) {
            if ($conv->attachment) {
                $new_data = [
                    'ticket_conversation_id' => $conv->id,
                    'path' => $conv->attachment,
                ];
                TicketConversationAttachment::create($new_data);
            }
        }

        //delete attachment column from ticket conversation
        Schema::table('ticket_conversations', function ($table) {
            $table->dropColumn('attachment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ticket_conversation_attachments');
    }
}
