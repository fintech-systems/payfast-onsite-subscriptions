<?php

namespace FintechSystems\Payfast\Components;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class Receipts extends Component
{
    public $user;

    public $receipts;

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $this->user = Auth::user();
    }

    /**
     * Render the component.
     *
     * @return View
     */
    public function render()
    {
        $this->receipts = $this->user->receipts;

        return view('vendor.payfast.components.receipts');
    }
}
