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
        $profileTypeKeys = config('constants.profile_type_keys');
        $arr = array_keys($profileTypeKeys);

        Schema::create('profiles', function (Blueprint $table) use($arr) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('tagline');
            $table->text('about');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->json('photos')->nullable();
            $table->enum('type', $arr)->default($arr[0]);
            $table->json('ban_users')->nullable();
            $table->string('facebook_social')->nullable();
            $table->string('whatsapp_social')->nullable();
            $table->string('x_social')->nullable();
            $table->string('youtube_social')->nullable();
            $table->string('website_social')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
