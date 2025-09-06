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
        $userSettingsKeys = config('constants.settings_user_keys');

        Schema::create('settings_app', function (Blueprint $table) use($booleanEnumType1Keys) {
            $table->string('id')->primary();
            $table->enum('status', $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->timestamps();
        });
        
        Schema::create('settings_tokens', function (Blueprint $table) use($booleanEnumType1Keys) {
            $table->string('id')->primary();
            $table->string('data')->nullable();
            $table->timestamps();
        });

        Schema::create('settings_socials', function (Blueprint $table) use($booleanEnumType1Keys) {
            $table->string('id')->primary();
            $table->enum('status', $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->string('url')->nullable();
            $table->timestamps();
        });

        Schema::create('settings_user', function (Blueprint $table) use($booleanEnumType1Keys, $userSettingsKeys) {
            $table->unsignedBigInteger('id')->primary();
            $table->enum($userSettingsKeys['my_about'], $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->enum($userSettingsKeys['my_photos'], $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->enum($userSettingsKeys['my_socials'], $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->enum($userSettingsKeys['my_phone'], $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->enum($userSettingsKeys['my_email'], $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->enum($userSettingsKeys['my_address'], $booleanEnumType1Keys)->default($booleanEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings_socials');
        Schema::dropIfExists('settings_app');
        Schema::dropIfExists('settings_user');
    }
};
