<?php

namespace App\View\Components\ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class button extends Component
{
    public $type;
    public $id;
    public $description;
    public $onclick;
    public $disabled;
    public $expressions;
    public $wireClick;

    /**
     * Create a new component instance.
     *
     * @param string $type
     * @param string|null $id
     * @param string|null $description
     * @param string|null $onclick
     * @param bool|null $disabled
     * @param string|null $expressions
     */
    public function __construct($type='button', $id=null, $description=null, $onclick=null, $disabled=null, $expressions=null, $wireClick=null)
    {
        $this->type = $type;
        $this->id = $id;
        $this->description = $description;
        $this->onclick = $onclick;
        $this->disabled = $disabled;
        $this->expressions = $expressions;
        $this->wireClick = $wireClick;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ui.button');
    }
}
