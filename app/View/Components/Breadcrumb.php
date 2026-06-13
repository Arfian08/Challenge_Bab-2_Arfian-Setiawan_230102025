<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Breadcrumb extends Component
{
    public function render(): View
    {
        return view('components.breadcrumb');
    }
}