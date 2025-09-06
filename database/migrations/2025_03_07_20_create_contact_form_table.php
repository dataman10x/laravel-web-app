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
        $maxChars = config('constants.max_mail_chars');

        Schema::create('contact_form', function (Blueprint $table)  use($maxChars){
            $table->id();
            $table->string('email');
            $table->string('subject');
            $table->string('message', $maxChars);
            $table->json('files')->nullable();
            $table->json('files_orig')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_form');
    }
};
