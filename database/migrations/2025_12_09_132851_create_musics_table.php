<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations
     */
    public function up(): void
    {
        Schema::create('musics', function (Blueprint $table) {
            $table->id();
             $table->string('title');

            // Foreign Keys
            $table->unsignedBigInteger('artist_id')->nullable();
            $table->unsignedBigInteger('album_id')->nullable();
            $table->unsignedBigInteger('genre_id')->nullable();

            $table->year('year')->nullable();
            $table->string('language')->nullable();
            $table->string('file_path');     // mp3 file path
            $table->string('image')->nullable();  // cover image

            $table->text('description')->nullable();
           $table->string('status')->default('normal');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('musics');
    }
};
