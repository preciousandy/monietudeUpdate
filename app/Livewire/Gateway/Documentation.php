<?php

namespace App\Livewire\Gateway;

use Livewire\Component;

class Documentation extends Component
{
    public function render()
    {
        if (auth()->check()) {
            return view('livewire.gateway.documentation')
                ->title('Developer API Documentation');
        }

        return view('livewire.gateway.documentation')
            ->extends('layouts.guest')
            ->title('Developer API Documentation');
    }
}
