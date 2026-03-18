<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class navigation extends Component
{
    /**
     * Create a new component instance.
     */
    public $backLink;
    public $titleimage;
    public $title;
    public $icon;
    public $button1Text;
    public $button2Text;
    public $button1Image;
    public $button2Image;
    public $button1Action;
    public $button2Action;
    public $button1Link;
    public $button2Link;
    public $button2OnClick;


    public function __construct(
        $backLink = null,
        $titleimage = 'images/refresh.png',
        $title = 'Cars',
        $icon = '[]',
        $button1Text = 'First Button',
        $button2Text = 'Second Button',
        $button1Image = 'images/add.png',
        $button2Image = 'images/sort_edit.png',
        $button1Action = null,
        $button2Action = null,
        $button1Link = null,
        $button2Link = null,
        $button2OnClick = null
    ) {
        $this->backLink = $backLink;
        $this->titleimage = $titleimage;
        $this->title = $title;
        $this->icon = $icon;
        $this->button1Text = $button1Text;
        $this->button2Text = $button2Text;
        $this->button1Image = $button1Image;
        $this->button2Image = $button2Image;
        $this->button1Action = $button1Action;
        $this->button2Action = $button2Action;
        $this->button1Link = $button1Link;
        $this->button2Link = $button2Link;
        $this->button2OnClick = $button2OnClick;
    }
    
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navigation');
    }
}
