<?php

namespace Database\Seeders;

use App\Models\ContentLarge;
use App\Models\ContentSmall;
use App\Models\SettingsApp;
use App\Models\SettingsSocials;
use App\Models\SettingsTokens;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $getRoles = config('constants.roles');
        $getGuards = config('constants.guards');
        $getBoolean = config('constants.boolean_enum_type_1');
        $getAppSettings = config('constants.settings_app_keys');
        $getTokensSettings = config('constants.settings_token_keys');
        $getSocialsSettings = config('constants.settings_socials_keys');
        $getContentSmall = config('constants.content_small_keys');
        $getContentLarge = config('constants.content_large_keys');

        try {
            $this->seedRoles($getRoles, $getGuards);
            $this->seedAppSettings($getAppSettings, $getBoolean);
            $this->seedTokensSettings($getTokensSettings);
            $this->seedSocialsSettings($getSocialsSettings, $getBoolean);
            $this->seedContentSmall($getContentSmall, $getBoolean);
            $this->seedContentLarge($getContentLarge, $getBoolean);
        } catch (\Throwable $th) {
            // throw $th;
        }        
    }

    private function seedRoles($roles, $guards)
    {
        $guardWebName = $guards['web'];
        
        foreach ($roles as $key => $item) {
            $role = $roles[$key];

            $check = Role::where('name', $role)->first();

            try {
                if(is_null($check)) {
                    Role::create([
                        'name' => $role,
                        'guard_name' => $guardWebName,
                    ]);
                }
            } catch (\Throwable $th) {
                //throw $th;
            }
        }
    }

    private function seedAppSettings($getSettings, $getBoolean)
    {
        $activeKey = $getBoolean[0];
        
        foreach ($getSettings as $key => $item) {
            $data = $getSettings[$key];

            $check = SettingsApp::find($data);

            try {
                if(is_null($check)) {
                    SettingsApp::factory()->create([
                        'id' => $data,
                        'status' => $activeKey,
                    ]);
                }
            } catch (\Throwable $th) {
                //throw $th;
            }
        }
    }

    private function seedTokensSettings($getSettings)
    {
        foreach ($getSettings as $key => $item) {
            $data = $getSettings[$key];

            $check = SettingsTokens::find($data);

            try {
                if(is_null($check)) {
                    SettingsTokens::factory()->create([
                        'id' => $data
                    ]);
                }
            } catch (\Throwable $th) {
                //throw $th;
            }
        }
    }

    private function seedSocialsSettings($getSettings, $getBoolean)
    {
        $activeKey = $getBoolean[0];
        
        foreach ($getSettings as $key => $item) {
            $data = $getSettings[$key];

            $check = SettingsSocials::find($data);

            try {
                if(is_null($check)) {
                    SettingsSocials::factory()->create([
                        'id' => $data,
                        'status' => $activeKey,
                    ]);
                }
            } catch (\Throwable $th) {
                //throw $th;
            }
        }
    }

    private function seedContentSmall($getSettings, $getBoolean)
    {
        $activeKey = $getBoolean[0];
        
        foreach ($getSettings as $key => $item) {
            $data = $getSettings[$key];

            $check = ContentSmall::find($data);

            try {
                if(is_null($check)) {
                    ContentSmall::factory()->create([
                        'id' => $data,
                        'status' => $activeKey,
                    ]);
                }
            } catch (\Throwable $th) {
                //throw $th;
            }
        }
        
        // ContentSmall::factory()->create([
        //     'id' => 'home_typing_text',
        //     'status' => 'ACTIVE',
        // ]);
    }

    private function seedContentLarge($getSettings, $getBoolean)
    {
        $activeKey = $getBoolean[0];
        
        foreach ($getSettings as $key => $item) {
            $data = $getSettings[$key];

            $check = ContentLarge::find($data);

            try {
                if(is_null($check)) {
                    ContentLarge::factory()->create([
                        'id' => $data,
                        'status' => $activeKey,
                    ]);
                }
            } catch (\Throwable $th) {
                // throw $th;
            }
        }
    }
}
