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
        $booleanEnumType1Keys = config('constants.boolean_enum_type_1', ['ACTIVE', 'INACTIVE']);
        $rangeEnumType1Keys = config('constants.range_enum_type_1', ['0','1','2','3','4','5']);
        
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id('id');
            $table->string('label', 191); // VARCHAR equivalent column
            $table->string('description', 499)->nullable();
            $table->timestamps(); // Adds created_at and updated_at columns
        });

        Schema::create('pages', function (Blueprint $table) use($booleanEnumType1Keys, $rangeEnumType1Keys) {
            $table->id('id'); // Auto-incrementing UNSIGNED INTEGER (primary key)
            $table->unsignedBigInteger('author_id'); // UNSIGNED INTEGER for the foreign key to users table
            $table->string('title', 191); // VARCHAR equivalent column
            $table->string('excerpt', 499)->nullable(); // VARCHAR equivalent column, nullable for the excerpt
            $table->text('body'); // TEXT column for the main content
            $table->string('image', 191)->nullable(); // VARCHAR equivalent column, nullable for the image path
            $table->string('slug', 191)->unique(); // VARCHAR equivalent column with a unique index for the slug
            $table->text('meta_description')->nullable(); // TEXT column, nullable for the meta description
            $table->text('meta_keywords')->nullable(); // TEXT column, nullable for the meta keywords
            $table->enum('status', $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]); // ENUM column for the status with a default value
            $table->enum('allow_comments', $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->boolean('is_default')->default(false);
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('parent_section_id')->nullable();
            $table->unsignedBigInteger('child_section_id')->nullable();
            $table->string('lockcode')->nullable();
            $table->timestamps(); // Adds created_at and updated_at columns

            // Foreign key constraint
            $table->foreign('child_section_id')->references('id')->on('page_sections')
                ->onUpdate('cascade')->onDelete('set null');
            $table->foreign('parent_section_id')->references('id')->on('page_sections')
                ->onUpdate('cascade')->onDelete('set null');
            $table->foreign('parent_id')->references('id')->on('pages')
                ->onUpdate('cascade')->onDelete('set null');
            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('pages');
    }
};
