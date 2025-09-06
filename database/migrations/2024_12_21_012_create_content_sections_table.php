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

        Schema::create('content_small', function (Blueprint $table) use($booleanEnumType1Keys) {
            $table->string('id')->primary();
            $table->string('data', 500)->nullable();
            $table->enum('status', $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->unsignedBigInteger('author_id')->nullable();
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('set null');
        });
        
        Schema::create('content_large', function (Blueprint $table) use($booleanEnumType1Keys) {
            $table->string('id')->primary();
            $table->text('body')->nullable();
            $table->enum('status', $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->unsignedBigInteger('author_id')->nullable();
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_small');
        Schema::dropIfExists('content_large');
    }
};
