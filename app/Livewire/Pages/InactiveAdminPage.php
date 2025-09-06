<?php

namespace App\Livewire\Pages;

use App\Models\User;
use Livewire\Component;

class InactiveAdminPage extends Component
{
    public $message;
    public $header;

    public function mount()
    {
        $this->message = "This channel of registration is restricted till Admin is setup!";
        $this->header = "Admin Setup not complete!";
        $this->locked();
    }

    public function render()
    {
        return view('livewire.pages.inactive-admin-page');
    }

    public function locked()
    {
        $users = User::count();
        if($users == 0) {
            $this->header = "App Config not complete!";
            $this->message = "A pre-configuration step is needed before Admin activation. Consult with the App provider.";
        }
        else if($users > 2) {
            $this->header = "Access Restriction!";
            $this->message = "This channel of Admin registration is now locked!";
        }

    }
}
