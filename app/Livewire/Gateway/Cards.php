<?php

namespace App\Livewire\Gateway;

use Livewire\Component;

class Cards extends Component
{
    public $email;
    public $notified = false;

    public function mount()
    {
        $this->email = auth()->user()->email ?? '';
    }

    public function notifyMe()
    {
        $this->notified = true;
        session()->flash('message', 'Thank you! We will notify you as soon as Monietude Virtual & Physical Cards launch.');
    }

    public function render()
    {
        return view('livewire.gateway.cards')
       
            ->title('Cards - Monietude');
    }
}
