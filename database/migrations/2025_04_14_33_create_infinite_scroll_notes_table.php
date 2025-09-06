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
        $gradientDirectionEnumType1Keys = config('constants.gradient_direction_enum_type_1');
        $gradientWidthEnumType1Keys = config('constants.scroller_width_enum_type_1');

        Schema::create('infinite_scroll_notes', function (Blueprint $table) use($rangeEnumType1Keys, $gradientDirectionEnumType1Keys, $gradientWidthEnumType1Keys) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('sub_title')->nullable();
            $table->string('summary')->nullable();
            $table->string('link_url')->nullable();
            $table->string('link_label')->nullable();
            $table->string('text_color')->nullable();
            $table->string('from_rgba')->nullable();
            $table->string('to_rgba')->nullable();
            $table->enum('direction', $gradientDirectionEnumType1Keys)->nullable()->default($gradientDirectionEnumType1Keys[0]);
            $table->enum('size_width', $gradientWidthEnumType1Keys)->nullable()->default($gradientWidthEnumType1Keys[0]);
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->unsignedBigInteger('author_id');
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
        Schema::dropIfExists('infinite_scroll_notes');
    }
};
