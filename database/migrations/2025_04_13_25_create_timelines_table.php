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

        

        Schema::create('timelines', function (Blueprint $table) use($rangeEnumType1Keys) {
            $table->id();
            $table->string('label');
            $table->string('slug');
            $table->string('summary', 500);
            $table->string('timeline_avatar')->nullable()->default(config('constants.default_images_paths.timeline_avatar'));
            $table->unsignedBigInteger('author_id');
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timelines');
    }
};
