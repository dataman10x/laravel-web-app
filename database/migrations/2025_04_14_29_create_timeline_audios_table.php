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
        $rangeEnumType1Keys = config('constants.range_enum_type_1', ['0','1','2','3','4','5']);

        Schema::create('timeline_audios', function (Blueprint $table) use($rangeEnumType1Keys) {
            $table->id();
            $table->unsignedBigInteger('record_id');
            $table->string('label')->nullable();
            $table->json('audio');
            $table->json('audio_orig')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('record_id')->references('id')->on('timeline_records')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeline_audios');
    }
};
