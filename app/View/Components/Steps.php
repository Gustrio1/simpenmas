<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Steps extends Component
{
    /**
     * Create a new component instance.
     */
    public $current;
    public $total;
    public function __construct($current = 1, $total = 4)
    {
        $this->current = $current;
        $this->total = $total;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.steps');
    }
}
