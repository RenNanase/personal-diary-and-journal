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
        Schema::create('daily_planners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->text('tif')->nullable();  //today i feel
            $table->integer('ryd')->nullable();  //rate your day
            $table->integer('tst')->nullable(); //today's sleep time
            $table->text('stress_level')->nullable();
            $table->text('wht')->nullable(); //what happened today
            $table->text('tia')->nullable(); //today i accomplished
            $table->text('grateful_for')->nullable();
            $table->text('reflections')->nullable();
            $table->text('wmma')->nullable(); //what make me angry
            $table->text('ta')->nullable(); //food
            $table->text('silmt')->nullable(); //something i love my self today
            $table->timestamps();
        });
    }
};
