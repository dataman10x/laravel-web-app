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
        $logsEnumType1Keys = config('constants.logs_enum_type_1');

        Schema::create('log_records', function (Blueprint $table) use($logsEnumType1Keys) {
            $table->id();
            $table->unsignedBigInteger('log_id');
            $table->string('label');
            $table->string('slug');
            $table->string('summary');
            $table->text('record')->nullable();
            $table->enum('type', $logsEnumType1Keys)->default($logsEnumType1Keys[0]);
            $table->string('icon')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->dateTime('record_at')->nullable();
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('log_id')->references('id')->on('logs')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_records');
    }
};