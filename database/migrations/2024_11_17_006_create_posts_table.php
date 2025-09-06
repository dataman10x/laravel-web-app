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
        $postEnumType1Keys = config('constants.post_enum_type_1', ['PUBLISHED', 'DRAFT', 'PENDING']);
        $booleanEnumType1Keys = config('constants.boolean_enum_type_1', ['ACTIVE', 'INACTIVE']);

        Schema::create('posts', function (Blueprint $table) use($postEnumType1Keys, $booleanEnumType1Keys) {
            $table->id('id'); // Auto-incrementing UNSIGNED INTEGER (primary key)
            $table->unsignedBigInteger('author_id'); // UNSIGNED INTEGER for the foreign key to the users table
            $table->unsignedInteger('category_id')->nullable(); // UNSIGNED INTEGER for the foreign key to the categories table, nullable
            $table->string('title', 191); // VARCHAR equivalent column
            $table->string('seo_title', 191)->nullable(); // VARCHAR equivalent column, nullable
            $table->text('excerpt')->nullable(); // TEXT column, nullable
            $table->text('body'); // TEXT column for the post content
            $table->string('image', 191)->nullable(); // VARCHAR equivalent column, nullable for the image path
            $table->string('slug', 191)->unique(); // VARCHAR equivalent column with a unique index for the slug
            $table->text('meta_description')->nullable(); // TEXT column, nullable for the meta description
            $table->text('meta_keywords')->nullable(); // TEXT column, nullable for the meta keywords
            $table->enum('status', $postEnumType1Keys)->default('DRAFT'); // ENUM column for the status with a default value
            $table->enum('allow_comments', $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->boolean('featured')->default(false); // TINYINT equivalent column for a boolean, with a default value
            $table->timestamps(); // Adds created_at and updated_at columns

            // Foreign key constraints
            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')
                ->onUpdate('cascade')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
