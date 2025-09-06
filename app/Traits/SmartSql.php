<?php

namespace App\Traits;

use App\Models\Broadcasts;
use App\Models\ContentSmall;
use App\Models\DirectMessages;
use App\Models\Page;
use App\Models\SettingsSocials;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

trait SmartSql
{
    use StorageManager;

    protected $refreshSql;
    protected $keyRefresh;
    protected $sqlCurrentRoute;
    protected $sqlMe;
    protected $waitTimerMinutes;
    protected $waitDataMinutes;
    protected $footerMainContent;
    protected $broadcastNavItems;
    protected $socialIcons;
    protected $socialEmail;
    protected $socialPhone;
    protected $broadcastsData;
    protected $broadcastsCount;
    protected $dmNew;
    protected $navPageItems;
    protected $footerNote;

    public function sqlMinutes()
    {
        $arr = [
            'short' => config('sql_requests.sql_short_minutes_pair'),
            'long' => config('sql_requests.sql_long_minutes_pair')
        ];
        return $arr;
    }

    public function sqlSeconds()
    {
        $arr = [
            'lock' => config('sql_requests.sql_lock_seconds'),
        ];
        return $arr;
    }

    public function sqlUserKey()
    {
        return config('sql_requests.sql_user');
    }

    public function getMe()
    {
        $dataKey = config('sql_requests.sql_user');
        $minutesPair = config('sql_requests.sql_short_minutes_pair');
        $secondsPair = config('sql_requests.sql_lock_seconds');
        return Cache::flexible(
            key: "$dataKey:" . Auth::id()??null,
            ttl: [
                now()->addMinutes($minutesPair[0]),
                now()->addMinutes($minutesPair[1])
            ],
            callback: function () {
                $me = Auth::user()??null;
                return $me;
            },
            lock: ['seconds' => $secondsPair]
        );
    }




    
    public function commonSqlRequest()
    {
        $this->waitTimerMinutes = config('sql_requests.sql_wait_timer_minutes');
        $this->waitDataMinutes = config('sql_requests.sql_wait_data_minutes');
        $this->keyRefresh = config('sql_requests.sql_refresh');
        $this->sqlMe = Auth::user();
        $this->refreshSql = $this->hasCache($this->keyRefresh);
        

        if(is_null($this->refreshSql)) {
            $this->footerMainContent = null;
            $this->broadcastNavItems = null;

            $this->reqSocials();
            $this->reqBroadcasts();
            $this->reqFooterNote();
            
            
            $this->addCache($this->keyRefresh, true, $this->waitTimerMinutes);
        }
    }

    protected function reqSocials()
    {
        $enums = config('constants.boolean_enum_type_1');
        $this->socialIcons = SettingsSocials::whereNotNull('url')->where('status', $enums[0])->get();
        
        $keys = config('constants.settings_socials_keys');
        $boolKeys = config('constants.boolean_enum_type_1');
        try {
            foreach ($this->socialIcons as $mail) {
                if($mail->id == $keys['email'] && $mail->status == $boolKeys[0]) {
                    if(!is_null($mail->url??null) && $mail->url !== '') {
                        $this->socialEmail = $mail->url;
                    }
                }
                if($mail->id == $keys['phone'] && $mail->status == $boolKeys[0]) {
                    if(!is_null($mail->url??null)) {
                        $this->socialPhone = $mail->url;
                    }
                }
            }

            $this->addCache(config('sql_requests.sql_social_email'), $this->socialEmail, $this->waitDataMinutes);
            $this->addCache(config('sql_requests.sql_social_phone'), $this->socialPhone, $this->waitDataMinutes);
        } catch (\Throwable $th) {
            //throw $th;
        }
        
        
        $this->addCache(config('sql_requests.sql_social_icons'), $this->socialIcons, $this->waitDataMinutes);
    }

    protected function reqBroadcasts()
    {
        $user = $this->sqlMe;
        $me = $user->id??null;
        
        $arr = [];
        try {
            if(!is_null($user)) {
                $username = $user->username;
                $prefix = config('seo.broadcast.name');
                $key = "$prefix-$username";
                $valueArr = $this->getCookie($key);

                if(!is_null($valueArr)) {
                    $arr = json_decode($valueArr);
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        $broadcasts = Broadcasts::where(function ($query) {
                $query->whereDate('start_at', '>=', Carbon::today()->toDateString())->orWhereNull('start_at');
            })
            ->where(function ($query) {
                $query->whereDate('end_at', '<=', Carbon::today()->toDateString())->orWhereNull('end_at');
            })
            ->where(function ($query) use ($me) {
                $query->orWhereJsonContains('whitelist', "$me")->orWhereNull('whitelist')->orWhereJsonLength('whitelist', 0);
            })
            ->where(function ($query) use ($me) {
                $query->whereJsonDoesntContain('blacklist', "$me")->orWhereNull('blacklist')->orWhereJsonLength('whitelist', 0);
        });
        
        $this->broadcastsData = $broadcasts
            ->whereNotIn('id', $arr)
            ->limit($this->limit)->select('id', 'title', 'broadcast', 'type', 'icon')
            ->orderBy('updated_at', 'desc')->get();
        
        
        $total = $broadcasts->whereNotIn('id', $arr)->count();
        $this->broadcastsCount = $this->numberForHumans($total);

        try {
            $countMessages = DirectMessages::where('target_id', $user->id)->whereNull('read_at')->count();
             $this->dmNew = $this->numberForHumans($countMessages);
        } catch (\Throwable $th) {
            //throw $th;
        }
        
        $this->addCache(config('sql_requests.sql_broadcasts_data'), $this->broadcastsData, $this->waitDataMinutes);
        $this->addCache(config('sql_requests.sql_broadcasts_count'), $this->broadcastsCount, $this->waitDataMinutes);
        $this->addCache(config('sql_requests.sql_dm_new'), $this->dmNew, $this->waitDataMinutes);
    }

    protected function reqFooterNote()
    {
        $type = config('constants.content_small_keys.footer_note');
        $status = config('constants.boolean_enum_type_1');
        $content = ContentSmall::whereId($type)->where('status', $status[0])->first();
        $this->footerNote = $content->data??null;
        $this->addCache(config('sql_requests.sql_footer_note'), $this->footerNote, $this->waitDataMinutes);
    }

}
