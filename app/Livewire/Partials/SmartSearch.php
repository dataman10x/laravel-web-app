<?php

namespace App\Livewire\Partials;

use App\Models\Page;
use App\Models\Posts;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Spatie\Searchable\Search;

class SmartSearch extends Component
{
    public $category;
    public $search;
    protected $data;
    public $categories;
    public $limit;

    public function mount()
    {
        $this->search = null;
        $this->data = [];
        $this->categories = config('constants.search_types');
        $this->category = $this->categories['all']['key'];
        $this->limit = config('constants.max_search_result');
    }

    public function render()
    {
        $searchResults = $this->data;
        return view('livewire.partials.smart-search', ['searchResults' => $searchResults]);
    }

    public function getData()
    {
        $search = $this->search;

        try {
            $this->doSearch($search);
            $this->search = null;
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function doSearch($search)
    {
        if($this->category == $this->categories['all']['key']) {
            $this->multipleSearch($search);
        }
        else {
            $this->singleSearch($search);
        }
    }

    protected function singleSearch($search)
    {
        if($this->category == $this->categories['users']['key']) {
            $this->data = (new Search())
            ->registerModel(User::class, 'firstname', 'lastname', 'username', 'email')
            ->search($search);
        }
        else if($this->category == $this->categories['posts']['key']) {
            $this->data = (new Search())
            ->registerModel(Posts::class, 'title', 'excerpt')
            ->limitAspectResults($this->limit)
            ->search($search);
        }
        else if($this->category == $this->categories['pages']['key']) {
            $this->data = (new Search())
            ->registerModel(Page::class, 'title', 'excerpt')
            ->limitAspectResults($this->limit)
            ->search($search);
        }
        else {
            $this->data = (new Search())
            ->registerModel(Posts::class, 'title', 'excerpt')
            ->limitAspectResults($this->limit)
            ->search($search);
        }
    }

    protected function multipleSearch($search)
    {
        if($this->category == $this->categories['all']['key']) {
            $this->data = (new Search())
            ->registerModel(User::class, 'firstname', 'lastname', 'username', 'email')
            ->registerModel(Posts::class, 'title', 'excerpt')
            ->registerModel(Page::class, 'title', 'excerpt')
            ->limitAspectResults($this->limit)
            ->search($search);
        }
    }
}
