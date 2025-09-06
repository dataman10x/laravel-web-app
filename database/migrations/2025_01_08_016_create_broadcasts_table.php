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
        $broadcastsEnumType1Keys = config('constants.broadcasts_enum_type_1');

        Schema::create('broadcasts', function (Blueprint $table) use($broadcastsEnumType1Keys) {
            $table->id();
            $table->enum('type', $broadcastsEnumType1Keys)->default($broadcastsEnumType1Keys[0]);
            $table->string('icon')->default('heroicon-s-bell-alert');
            $table->string('title', 200)->nullable();
            $table->string('broadcast', 1000);
            $table->json('whitelist')->nullable();
            $table->json('blacklist')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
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
        Schema::dropIfExists('broadcasts');
    }
};
