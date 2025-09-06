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
        Schema::create('direct_messages', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->text('message');
            $table->json('images')->nullable();
            $table->json('images_orig')->nullable();
            $table->json('files')->nullable();
            $table->json('files_orig')->nullable();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('target_id');
            $table->dateTime('read_at')->nullable();
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('target_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('direct_replies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('message_id');
            $table->text('message');
            $table->json('images')->nullable();
            $table->json('images_orig')->nullable();
            $table->json('files')->nullable();
            $table->json('files_orig')->nullable();
            $table->unsignedBigInteger('owner_id');
            $table->dateTime('read_at')->nullable();
            $table->timestamps();


            $table->foreign('message_id')->references('id')->on('direct_messages')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('owner_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direct_replies');
        Schema::dropIfExists('direct_messages');
    }
};
