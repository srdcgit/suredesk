<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRatingToTicketFeedbackTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ticket_feedback', function (Blueprint $table) {
            $table->text('rating')
            ->after('message')
            ->nullable();
        });
    }

    public function down()
    {
        Schema::table('ticket_feedback', function (Blueprint $table) {
            //
        });
    }
}
