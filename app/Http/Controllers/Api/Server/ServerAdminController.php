<?php

namespace App\Http\Controllers\Api\Server;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use DateTime;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServerAdminController extends Controller
{
    public $resArr;

    public function __construct()
    {
        $this->resArr = [];
    }

    public function index(String $type = '')
    {
        $request = new Request();

        switch ($type) {
            case 'server-clear':
                return $this->clear($request);
                break;
            case 'server-regenerate':
                return $this->regenerate($request);
                break;
            case 'server-delete-log':
                return $this->deleteLog($request);
                break;

            default:
                return response("Requested resource was not found!", config('constants.error_codes.not_found'))->header('Content-Type', 'text/json');
                break;
        }
    }

    private function response(mixed $message, bool $isSuccess = true, bool $isJson = true)
    {
        $res = null;

        if($isJson) {
            $res = response()->json([
                "success" => $isSuccess,
                "message" => $message
            ]);
        }
        else {
            $res = response()->json([
                "success" => $isSuccess,
                "message" => $message
            ]);
        }
        return $res;
    }

    public function updateSchema(Request $request)
    {
        $responsetype = $_POST["type"];
        $responsetype = !is_null($responsetype)? $responsetype: null;

        // verify if autorized
        $secret = MASTER_SECRET;
        $param = null;
        $seederApply = null;
        $param = htmlspecialchars($_POST["key"]);

        if($secret !== $param) {
            $message = "You are not allowed to update schema";
            
            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        }

        try {
            $seederApply = htmlspecialchars($_POST["seeder"]);
        } catch (\Throwable $th) {
            //throw $th;
        }

        try {
            if(env('ADMIN_UPDATE_ACTIVE', false)) {

                // update comments & blog
                // Schema::dropIfExists('comments');

                // Schema::table('sample_table', function (Blueprint $table) {
                //     $table->dropColumn('label');
                //     $table->string('ref');
                //     $table->string('answer')->change();
                //    $table->enum('type', $arr)->default($arr[0]);
                //     $table->foreign('id')->references('id')->on('user')->onDelete('cascade');
                //     $table->dropForeign(['vote_id']);
                //     $table->index(['ref']);
                // });

                // Schema::table('users', function (Blueprint $table) {
                //     $table->after('password', function (Blueprint $table) {
                //         $table->string('facebook_id')->nullable();
                //     });
                // });

                /**
                 * EDIT BELOW ONLY
                 */

                //  $this->foreignKeyDrop();

                //  $this->activeSchemaDrop();
                 
                //  $this->activeSchemaTables();

                if(!is_null($seederApply)) {
                    // $this->activeSeeders();
                }

                $message = '---NONE---';

                if(count($this->resArr??[]) > 0) {
                    $getRes = implode('. ', $this->resArr);
                    $message = "Actions performed: $getRes";
                }
            } else {
                $message = 'Requested Schema update failed. Admin Update is inactive.';
            }

            $isJson = !is_null($responsetype)? true: false;
            return $this->response($message, true, $isJson);
        } catch (\Throwable $th) {
            $message = 'Something went wrong! Schema was not modified.';
            $message = json_encode($th);

            $isJson = !is_null($responsetype)? true: false;
            return $this->response($message, true, $isJson);
        }
    }

    private function activeSchemaDrop()
    {
        $message = 'Drop Tables began';

        Schema::dropIfExists('log_records');
        Schema::dropIfExists('logs');
        Schema::dropIfExists('timeline_audios');
        Schema::dropIfExists('timeline_videos');
        Schema::dropIfExists('timeline_images');
        Schema::dropIfExists('timeline_records');
        Schema::dropIfExists('timelines');
        Schema::dropIfExists('infinite_scroll_images');
        Schema::dropIfExists('infinite_scroll_notes');

        $message = $message . ', completed';
        array_push($this->resArr, $message);
    }

    private function foreignKeyDrop()
    {
        /**
         * TYPES as explained:
         * cascade: all related rows in child tables are deleted as well
         * restrict: delete operation is aborted if there are any related rows in child tables
         * set null: values of foreign key columns in child tables are set to NULL
         * set default: values of foreign key columns in child tables are set to their default values
         */

         $message = 'Drop Foreign keys began';

        // Schema::table('direct_replies', function (Blueprint $table) {
        //    $table->dropForeign(['message_id']);
        // });

        $message = $message . ', completed';
        array_push($this->resArr, $message);
    }

    private function activeSchemaTables()
    {
        $booleanEnumType1Keys = config('constants.boolean_enum_type_1', ['ACTIVE', 'INACTIVE']);
        $galleryEnumType1Keys = config('constants.gallery_enum_type_1', ['GALLERY', 'SLIDER', 'BOTH']);
        $userSettingsKeys = config('constants.settings_user_keys');
        $broadcastsEnumType1Keys = config('constants.broadcasts_enum_type_1', ['ACTIVE', 'INACTIVE']);
        $profileTypeKeys = config('constants.profile_type_keys');
        $timelineEnumType1Keys = config('constants.timeline_enum_type_1');
        $logsEnumType1Keys = config('constants.logs_enum_type_1');
        $rangeEnumType1Keys = config('constants.range_enum_type_1', ['0','1','2','3','4','5']);
        $gradientDirectionEnumType1Keys = config('constants.gradient_direction_enum_type_1');
        $gradientWidthEnumType1Keys = config('constants.scroller_width_enum_type_1');
        $gradientWidthEnumType2Keys = config('constants.scroller_width_enum_type_2');
        $arr = array_keys($profileTypeKeys);
        
        $message = 'Schema update began';
        
        Schema::create('timelines', function (Blueprint $table) use($rangeEnumType1Keys) {
            $table->id();
            $table->string('slug');
            $table->string('label');
            $table->string('summary', 500);
            $table->string('timeline_avatar')->nullable()->default(config('constants.default_images_paths.timeline_avatar'));
            $table->unsignedBigInteger('author_id');
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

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
        
        Schema::create('timeline_images', function (Blueprint $table) use($rangeEnumType1Keys) {
            $table->id();
            $table->unsignedBigInteger('record_id');
            $table->string('label')->nullable();
            $table->json('image');
            $table->json('image_orig')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('record_id')->references('id')->on('timeline_records')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        
        Schema::create('timeline_videos', function (Blueprint $table) use($rangeEnumType1Keys) {
            $table->id();
            $table->unsignedBigInteger('record_id');
            $table->string('label')->nullable();
            $table->json('video');
            $table->json('video_orig')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('record_id')->references('id')->on('timeline_records')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        
        Schema::create('timeline_audios', function (Blueprint $table) use($rangeEnumType1Keys) {
            $table->id();
            $table->unsignedBigInteger('record_id');
            $table->string('label')->nullable();
            $table->json('audio');
            $table->json('audio_orig')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('record_id')->references('id')->on('timeline_records')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('logs', function (Blueprint $table) use($rangeEnumType1Keys) {
            $table->id();
            $table->string('label');
            $table->string('summary', 500);
            $table->unsignedBigInteger('author_id');
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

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

        Schema::create('infinite_scroll_images', function (Blueprint $table) use($rangeEnumType1Keys, $gradientWidthEnumType2Keys) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('sub_title')->nullable();
            $table->string('summary')->nullable();
            $table->string('link_url')->nullable();
            $table->string('avatar')->nullable()->default(config('constants.default_images_paths.no_image'));
            $table->enum('size_width', $gradientWidthEnumType2Keys)->nullable()->default($gradientWidthEnumType2Keys[0]);
            $table->enum('order_number', $rangeEnumType1Keys)->default($rangeEnumType1Keys[0]);
            $table->unsignedBigInteger('author_id');
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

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
        
        $message = $message . ', completed';
        array_push($this->resArr, $message);
    }

    private function activeSeeders()
    {
        $message = 'Seeder began';
        
        // seed tables
        if (
            Schema::hasTable('roles') && 
            Schema::hasTable('settings_tokens') && 
            Schema::hasTable('settings_app') && 
            Schema::hasTable('settings_socials') && 
            Schema::hasTable('content_small') && 
            Schema::hasTable('content_large')
            ) {
            Artisan::call('db:seed', ['--class' => 'DatabaseSeeder', '--force' => true]);
        }

        $message = $message . ', completed';
        array_push($this->resArr, $message);
    }

    public function migrateSchema(Request $request)
    {
        $secret = MASTER_SECRET;
        $param = null;
        $reset = null;
        $seeder = null;

        try {
            $param = htmlspecialchars($_POST["key"]);
            $reset = htmlspecialchars($_POST["reset"]);
            $seeder = htmlspecialchars($_POST["seeder"]);
            $success = false;

            if(!env('ADMIN_UPDATE_ACTIVE', false)) {
                $response = 'Requested Schema update failed. Admin Update is inactive.';
            }
            else if($secret === $param) {
                // create dynamic_config table if not exist
                // if (!Schema::hasTable('dynamic_configs')) {
                //     Schema::create('dynamic_configs', function (Blueprint $table) {
                //         $table->id();
                //         $table->string('key');
                //         $table->json('values');
                //     });
                // }

                // then migrate
                Artisan::call('optimize:clear');
                $arr = [];
                if(is_null($reset)) {
                    Artisan::call('migrate');

                    $res = Artisan::output();
                    array_push($arr, $res);
                }
                else {
                    if(is_null($seeder)) {
                        Artisan::call('migrate:fresh');

                        $res = Artisan::output();
                        array_push($arr, $res);
                    }
                    else {
                        Artisan::call('migrate:fresh', ['--seed' => true, '--seeder' => 'DatabaseSeeder', '--force' => true]);
                       
                        $res = Artisan::output();
                        array_push($arr, $res);
                    }
                }

                $response = implode('; ', $arr);
                $success = true;
            } else {
                $response = 'You do not have the required authorization to perform this task';
            }
            // echo($response);
            
            $isJson = true;
            return $this->response($response, $success, $isJson);
        } catch (\Throwable $th) {
            $message = 'Something went wrong or the needed key is null';
            $isJson = true;
            return $this->response($message, false, $isJson);
        }
    }

    public function telegramWebhook(Request $request)
    {
        $responsetype = $_POST["type"];
        $responsetype = !is_null($responsetype)? $responsetype: null;
        // $user = auth()->user();

        // verify if autorized
        $secret = MASTER_SECRET;
        $param = null;
        $res = [];
        $param = htmlspecialchars($_POST["key"]);
        // $url = htmlspecialchars($_POST["url"]);

        if($secret !== $param) {
            $message = "You are not allowed to update schema";
            
            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        }

        try{
            // composer dump-autoload
            // php artisan botman:telegram:register
            $updates = json_encode([
                'update_id',
                'message',
                'callback_query',
                'poll',
                'poll_answer',
                'message_reaction',
                'message_reaction_count'
            ], true);
            $encodeUpdates = urlencode($updates);
            $params = "allowed_updates=$encodeUpdates";

            $webhookPath = config('constants.telegram_webhook_path');
            $configMessage = Http::post("$webhookPath&$params");

            // Artisan::call("bot:set-webhook $url");
            // $configMessage = Artisan::output();
            // $title = 'Telegram webhook was set';
            
            $isJson = !is_null($responsetype)? true: false;
            $this->response($configMessage, true, $isJson);
         } catch(\Exception $th){
            $message = 'You need to login to perform this request';
            $message = json_encode($th);

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
            Log::error($th);
         }
    }

    public function up(Request $request)
    {
        $secret = env('MAINTENANCE_SECRET');
        $param = htmlspecialchars($_POST["key"]);

        $responsetype = $_POST["secret"];
        $responsetype = !is_null($responsetype)? $responsetype: null;

        if($secret !== $param) {
            $message = "You are not allowed to update schema";
            
            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        }
        
        try {
            Artisan::call('up');
            $message = Artisan::output();

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        } catch (\Throwable $th) {
            $message = 'Something went wrong OR You need to login to perform this request';
            // $message = json_encode($th);

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        }
    }

    public function down(Request $request)
    {
        $secret = env('MAINTENANCE_SECRET');
        $param = htmlspecialchars($_POST["key"]);

        $responsetype = $_POST["secret"];
        $responsetype = !is_null($responsetype)? $responsetype: null;

        if($secret !== $param) {
            $message = "You are not allowed to update schema";
            
            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        }
        
        try {
            Artisan::call('down', [
                '--secret' => $secret
            ]);
            $message = Artisan::output();

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        } catch (\Throwable $th) {
            $message = 'Something went wrong OR You need to login to perform this request';
            // $message = json_encode($th);

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
        }
    }

    public function upX(Request $request)
    {
        // Artisan::call('up');
        // $configMessage = Artisan::output();

        $files = Arr::where(Storage::disk('framework')->files(),
            function($filename) {
                return $filename === 'down' || $filename === 'maintenance.php';
            });

            $count = count($files);

            if(Storage::disk('framework')->delete($files)) {
                // $feedback = $this->info(sprintf('Deleted %s %s!', $count, Str::plural('file', $count)));
                $feedback = sprintf('Deleted %s %s!', $count, Str::plural('file', $count));
                
                $isJson = true;
                $this->response($feedback, true, $isJson);
            } else {
                // $feedback = $this->error('Error in deleting log files!');
                $feedback = 'Error in deleting log files!';
                $isJson = true;
                $this->response($feedback, true, $isJson);
            }
    }

    public function downX(Request $request)
    {
        $secret = MASTER_SECRET;
        $param = null;

        $responsetype = null;
        try{
            $responsetype = $_POST["type"];
            $responsetype = !is_null($responsetype)? $responsetype: null;
            $param = htmlspecialchars($_POST["key"]);
            $message = '';
            $success = false;

            if($secret === $param) {
                Artisan::call("down", ["--secret" => $secret]);

                $message = config('constants.success.maintenance_down');
            } else {
                $message = config('constants.errors.unauthorized_cmd');
            }

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
         } catch(\Exception $th){
            $message = 'You need to login to perform this request';
            $message = json_encode($th);

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
         }
    }

    public function clear(Request $request)
    {
        $responsetype = null;
        try{
            $responsetype = $_POST["type"];
            $responsetype = !is_null($responsetype)? $responsetype: null;
            $message = '';

            // verify if autorized
            $secret = MASTER_SECRET;
            $param = null;
            $param = htmlspecialchars($_POST["key"]);

            if($secret == $param) {
                Artisan::call("clear:init");
                $message = Artisan::output();

                // $configMessage = config('constants.success.server_clear_caches');
            } else {
                $message = config('constants.errors.unauthorized_cmd');
            }

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
         } catch(\Exception $th){
            $message = 'You need to login to perform this request';
            $message = json_encode($th);
            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, false, $isJson);
         }
    }

    public function regenerate(Request $request)
    {
        $responsetype = null;
        try{
            $responsetype = $_POST["type"];
            $responsetype = !is_null($responsetype)? $responsetype: null;
            $configMessage = '';

            // verify if autorized
            $secret = MASTER_SECRET;
            $param = null;
            $param = htmlspecialchars($_POST["key"]);

            if($secret == $param) {
            // composer dump-autoload
                    Artisan::call('dump-autoload');
                    $configMessage = 'App structure was regenerated';
            } else {
                $configMessage = 'Error occured!';
            }

            $isJson = !is_null($responsetype)? true: false;
            $this->response($configMessage, true, $isJson);
         } catch(\Exception $th){
            $message = 'You need to login to perform this request';
            $message = json_encode($th);
            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, false, $isJson);
         }
    }

    public function link(Request $request)
    {
        $secret = MASTER_SECRET;
        $param = null;

        try {
            $param = htmlspecialchars($_POST["key"]);
            $success = false;

            if($secret === $param) {
                Artisan::call('storage:link');
                $response = Artisan::output();
                $success = true;
            } else {
                $response = 'You do not have the required authorization to perform this task';
            }

            $isJson = true;
            $this->response($response, $success, $isJson);
        } catch (\Throwable $th) {
            // echo('You need a key to perform this task');
            $message = 'You need a key to perform this task';
            $isJson = true;
            $this->response($message, false, $isJson);
        }
    }

    public function deleteLog(Request $request)
    {
        $responsetype = $_POST["type"];
        $responsetype = !is_null($responsetype)? $responsetype: null;
        $secret = MASTER_SECRET;
        $param = null;

        try {
            $param = htmlspecialchars($_POST["key"]);
            $message = '';
            $success = false;

            if($secret === $param) {
                Artisan::call("delete:log");

                $success = true;
                $message = config('constants.success.server_delete_log');
            } else {
                $message = config('constants.errors.unauthorized_cmd');
            }

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
         } catch(\Exception $th){
            $message = 'You need to login to perform this request';
            $message = json_encode($th);

            $isJson = !is_null($responsetype)? true: false;
            $this->response($message, true, $isJson);
         }
    }
}
