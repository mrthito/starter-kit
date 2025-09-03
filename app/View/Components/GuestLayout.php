<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  string|null  $page  The name of the page to render.
     * @param  string|null  $layout  The name of the layout to render.
     */
    public function __construct(
        private $page = null,
        private $layout = null
    ) {}

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        $title = $this->page->title ? $this->page->title.' | '.config('app.name') : config('app.name');

        return match ($this->layout) {
            'admin' => view('admin.layouts.guest', compact('title')),
            'auth' => view('layouts.auth', compact('title')),
            default => view('layouts.guest', compact('title')),
        };
    }
}
