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
        $timelineEnumType1Keys = config('constants.timeline_enum_type_1');

        Schema::create('timeline_records', function (Blueprint $table) use($timelineEnumType1Keys) {
            $table->id();
            $table->unsignedBigInteger('timeline_id');
            $table->string('label');
            $table->string('slug');
            $table->string('summary', 500);
            $table->text('detail')->nullable();
            $table->string('record_avatar')->nullable()->default('demo/record-avatar.png');
            $table->enum('type', $timelineEnumType1Keys)->default($timelineEnumType1Keys[0]);
            $table->string('icon')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->dateTime('record_at')->nullable();
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('timeline_id')->references('id')->on('timelines')
                ->onUpdate('cascade')->onDelete('cascade');
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeline_records');
    }
};
