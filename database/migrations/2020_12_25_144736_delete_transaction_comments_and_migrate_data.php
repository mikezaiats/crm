<?php

use App\Models\Comment;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeleteTransactionCommentsAndMigrateData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // migrate data
        $transactionComment = DB::select('SELECT * FROM `transaction_comments`');
        foreach ($transactionComment as $comment) {
            Comment::insert([
                'model_id' => $comment->transaction_id,
                'model_type' => 'App\\Models\\Transaction',
                'admin_user_id' => $comment->admin_user_id,
                'comment' => $comment->comment,
                'attachment' => $comment->attachment,
                'created_at' => $comment->created_at,
            ]);
        }

        Schema::table('transaction_comments', function (Blueprint $table) {
            Schema::dropIfExists('transaction_comments');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transaction_comments', function (Blueprint $table) {
        });
    }
}
