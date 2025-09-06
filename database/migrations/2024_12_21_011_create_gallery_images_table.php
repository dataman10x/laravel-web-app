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
        $galleryEnumType1Keys = config('constants.gallery_enum_type_1', ['GALLERY', 'SLIDER', 'BOTH']);

        Schema::create('gallery_images', function (Blueprint $table) use($galleryEnumType1Keys) {
            $table->id();
            $table->json('image');
            $table->json('image_orig')->nullable();
            $table->enum('placement', $galleryEnumType1Keys)->default('GALLERY');
            $table->unsignedBigInteger('author_id');
            $table->integer('order_number')->nullable()->default(0);
            $table->string('collection_name')->nullable()->default('general');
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
        Schema::dropIfExists('gallery_images');
    }
};
