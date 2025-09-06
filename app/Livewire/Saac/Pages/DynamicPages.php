<?php

namespace App\Livewire\Saac\Pages;

use App\Models\Page;
use App\Models\User;
use App\Traits\SmartNotify;
use App\Traits\SmartSql;
use App\Traits\StorageManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Session;
use Livewire\WithPagination;

class DynamicPages extends Component
{
    use WithPagination, SmartNotify, SmartSql;

    public $pageData;
    public $imagePath;
    public $pageImage;
    public $pageAuthor;
    public $pagesMode;
    public $inputlockcode;
    public $uniqueViews;
    protected $me;
    protected $userKey;
    protected $rMinutes;
    protected $rSeconds;
    
    public $cookieKey;
    public $slug;
    public $extras;
    public $cid;
    public $pagelockcode;
    public array $modeType = [
        'page' => 'page',
        'pages' => 'pages', 
        'notfound' => 'not-found',
        'lockcode' => null
    ];


    public function mount(Request $request)
    {
        $this->pagesMode = $this->modeType['pages'];
        $this->noticeType = config('constants.notice_types.info');
        $this->noticeMode = config('constants.inline_notice_mode');
        $this->notifyDuration = config('constants.notify_duration');
        $this->inputlockcode = null;
        $this->userKey = $this->sqlUserKey();
        $this->rMinutes = $this->sqlMinutes();
        $this->rSeconds = $this->sqlSeconds();
        // $this->me = $this->getMe();
        $this->uniqueViews = 0;
        
        if(!is_null($request['extras'])) {
            $this->extras = $request['extras'];
        }
        
        if(!is_null($request['cid'])) {
            $this->cid = $request['cid'];
        }
        
        if(!is_null($request['slug'])) {
            $appSlug = env('APP_SLUG');
            $prefix = config('constants.cookies.pages');
            $this->slug = $request['slug'];
            $this->cookieKey = $appSlug . $prefix . $this->slug;
            $this->pageMode();

        //    $this->deleteCookie($this->cookieKey);
        }

    }

    public function render()
    {
        $this->cookie =$this->getCookie($this->cookieKey);
        $dataKey = config('sql_requests.sql_nav_other_page_items');
        
        if($this->pagesMode == $this->modeType['pages']) {
            $pages = Cache::flexible(
                key: $dataKey,
                ttl: [
                    now()->addMinutes($this->rMinutes['long'][0]),
                    now()->addMinutes($this->rMinutes['long'][1])
                ],
                callback: function () {                    
                    $statusKey = config('constants.boolean_enum_type_1');
                    return Page::where('is_default', false)->where('status', $statusKey[0])->orderBy('created_at', 'desc')->paginate(config('constants.page_paginator_max'));
                },
                lock: ['seconds' => $this->rSeconds['lock']]
            );
            return view('livewire.saac.pages.dynamic-pages', compact('pages'));
        }
        else if($this->pagesMode == $this->modeType['page']) {
                $showPage = false;
            if(!is_null($this->cookie) && $this->pagelockcode == $this->cookie) {
                $showPage = true;
            }
            else if(is_null($this->pagelockcode)) {
                $showPage = true;
            }

            if($showPage) {
                $getData = $this->page();
                
                $parentPage = $getData['parentPage'];
                $childrenPages = $getData['childrenPages'];
                $relatedPages = $getData['relatedPages'];
                
                return view('livewire.saac.pages.dynamic-page-view', compact('parentPage', 'childrenPages', 'relatedPages'));
            }
            else {
                return view('livewire.pages.dynamic-page-authorization');
            }
        }
        else {
            return view('components.fallback-page');
        }
        
    }

    public function pageMode()
    {
        $statusKey = config('constants.boolean_enum_type_1');
        $this->cookie = $this->getCookie($this->cookieKey);
        $paginateArr = [];

        try {
            $page = Page::where('slug', $this->slug)->where('status', $statusKey[0])->firstOrFail();
            $this->pagelockcode = $page->lockcode;

            $this->pagesMode = $this->modeType['page'];
        } catch (\Throwable $th) {
            $this->pagesMode = $this->modeType['notfound'];
        }

        return $paginateArr;
    }

    public function page()
    {
        $this->cookie = $this->getCookie($this->cookieKey);
        $paginateArr = [];

        try {
            $dataKey = config('sql_requests.sql_nav_other_page_items');
            $statusKey = config('constants.boolean_enum_type_1');
            $paginateArr = Cache::flexible(
                key: "$dataKey",
                ttl: [
                    now()->addMinutes($this->rMinutes['long'][0]),
                    now()->addMinutes($this->rMinutes['long'][1])
                ],
                callback: function () use($statusKey) {
                    $page = Page::where('slug', $this->slug)->where('status', $statusKey[0])->firstOrFail();
                    $getImage = $page->image;
                    $getAuthor = $page->user;
                    $image = asset("$getImage");
                    
                    $parentPage = $page->parentPage();
                    $childrenPages = $page->childrenPages();
                    $relatedPages = $page->relatedPages();
                    
                    $this->pageData = $page;
                    $this->pageImage = $image;
                    $this->imagePath = asset("storage/$getImage");
                    $this->pageAuthor = $getAuthor;            
        
                    $paginateArr = [
                        'parentPage' => $parentPage,
                        'childrenPages' => $childrenPages,
                        'relatedPages' => $relatedPages
                    ];
        
                    $this->pageData->addViews($this->pageData, $this->slug);
                    $this->uniqueViews = $this->pageData->getViews($this->pageData, $this->slug);

                    return $paginateArr;
                },
                lock: ['seconds' => $this->rSeconds['lock']]
            );
        } catch (\Throwable $th) {
            //
        }

        return $paginateArr;
    }

    public function updatedInputlockcode ()
    {
        // $this->page();
        $this->cookie =$this->getCookie($this->cookieKey);

        $noticeType = config('constants.notice_types.success');
        
        $page = Page::where('slug', $this->slug)->firstOrFail();
        $this->pagelockcode = $page->lockcode;
        
        if(!is_null($this->inputlockcode) && $this->inputlockcode !== '' &&
            ($this->pagelockcode == $this->inputlockcode)) {

            $isSet =$this->setCookie($this->cookieKey,
                $this->pagelockcode,
                60 * 60 * 24 * 7
            );

            $this->noticeMessage = null;
            
            $noticeMessage = "Congratulations! Your Lock code matched. Enjoy🤩";
            $this->smartNotice(message:$noticeMessage, title:'Redirecting...', type:'success',
                redirect:route('pages', [$this->slug]), duration:$this->notifyDuration, sound: true, eventName:'notify');
        }
        else {
            $noticeMessage = "'$this->inputlockcode' is not correct!";
            $noticeType = config('constants.notice_types.danger');

            if($this->inputlockcode == '') {
                $noticeMessage = "Key cannot be empty!";
            }

            $this->notice($noticeMessage, $noticeType, $this->noticeMode);
        }
    }
}
