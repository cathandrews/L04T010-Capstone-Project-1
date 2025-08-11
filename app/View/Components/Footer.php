<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Footer Component
 *
 * This component is responsible for rendering the footer section of the webpage.
 * It typically contains links, copyright information, and other relevant footer content.
 */
class Footer extends Component
{
    /**
     * Create a new component instance.
     *
     * This constructor can be used to initialize any necessary properties or configurations
     * for the footer component.
     */
    public function __construct()
    {

    }

    /**
     * Get the view / contents that represent the component.
     *
     * This method renders the footer view.
     *
     * @return View|Closure|string
     */
    public function render(): View|Closure|string
    {
        return view('components.footer');
    }
}
