<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Livewire\Attributes\Session;

trait StorageManager
{
    #[Session()]
    public $cookie;

    public function setCookie(string $key, $data, int $minutes = 1)
    {
        Cookie::queue(
            Cookie::make($key, $data, time() + $minutes, '/', null, true, false)
        );
        return true;
    }

    public function getCookie(mixed $key)
    {
        $data = null;
        try {
            $data = Cookie::get($key);
        } catch (\Throwable $th) {
            // throw $th;
        }
        
        return $data;
    }

    public function deleteCookie(string $key)
    {
        Cookie::queue(
            Cookie::forget($key)
        );
    }

    public function createCache(string $key, $data, int $minutes = 1)
    {
        return Cache::create($key, $data, now()->addMinutes($minutes));
    }

    public function addCache(string $key, $data, int $minutes = 1)
    {
        return Cache::add($key, $data, now()->addMinutes($minutes));
    }

    public function hasCache(string $key)
    {
        // return Cookie::get($key);
        $res = Cache::has($key);
        return $res == ''? null: $res;
    }

    public function getCache(string $key, ?string $default)
    {
        // return Cookie::get($key);
        $res = Cache::get($key, $default);
        return $res == ''? null: $res;
    }

    public function deleteCache($key)
    {
        Cache::forget($key);
    }

    public function clearCache()
    {
        Cache::flush();
    }

    public function pageUrl()
    {
        return request()->segment(1);
    }
}
