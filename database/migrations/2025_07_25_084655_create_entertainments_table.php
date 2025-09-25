<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('entertainments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->enum('type', ['movie', 'series', 'animation']);
            $table->string('status')->nullable();
            $table->float('rating')->nullable();
            $table->text('comment')->nullable();
            $table->text('sinopsis')->nullable();
            $table->string('current_episode')->nullable();
            $table->string('total_episodes')->nullable();
            $table->string('platform')->nullable();
            $table->string('picture')->nullable();
            $table->date('started_at')->nullable();
            $table->date('finished_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entertainments');
    }
};
