<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRatingFeedbackTable extends Migration
{
    public function up()
    {
        Schema::create('rating_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->unique()->constrained('pengaduans')->onDelete('cascade');
            $table->tinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rating_feedback');
    }
}