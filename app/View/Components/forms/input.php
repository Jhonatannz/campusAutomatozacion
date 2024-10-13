<?php

namespace App\View\Components\forms;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class input extends Component
{
    public $type;
    public $required;
    public $name;
    public $id;
    public $value;
    public $label;
    public $disabled;
    public $readonly;
    public $expressions;
    public $maxlength;
    public $minlength;
    public $max;
    public $min;
    public $placeholder;
    public $onchange;
    public $onclick;
    public $oninput;
    public $onkeypress;
    public $accept;
    public $checked;
    public $wireModel;
    public $wireKeydown;
    public $wireChange;

     /**
     * Create a new component instance.
     * 
     * @param string $type        El tipo de input (por defecto 'text').
     * @param bool $required      Indica si el input es requerido.
     * @param string|null $name   El nombre del input.
     * @param string|null $id     El ID del input.
     * @param mixed|null $value   El valor del input.
     * @param string|null $label  El texto del label asociado al input.
     * @param bool|null $disabled Indica si el input está deshabilitado.
     * @param bool|null $readonly Indica si el input es de solo lectura.
     * @param string|null $expressions  Expresiones para validación del input.
     * @param int|null $maxlength  La longitud máxima del input.
     * @param int|null $minlength  La longitud mínima del input.
     * @param int|null $max       El valor máximo permitido para el input.
     * @param int|null $min       El valor mínimo permitido para el input.
     * @param string|null $placeholder  El texto del placeholder del input.
     * @param string|null $onchange    El evento onChange del input.
     * @param string|null $onclick     El evento onClick del input.
     * @param string|null $oninput     El evento onInput del input.
     * @param string|null $onkeypress  El evento onKeyPress del input.
     * @param string|null $accept      El tipo de archivos aceptados para input file.
     * @param bool|null $checked   Indica si el input checkbox o radio está marcado.
     */

    public function __construct($type = 'text',$required=null,
        $name=null,
        $id=null,
        $value=null,
        $label=null,
        $disabled=null,
        $readonly=null,
        $expressions=null,
        $maxlength=null,
        $minlength=null,
        $max=null,
        $min=null,
        $placeholder=null,
        $onchange=null,
        $onclick=null,
        $oninput=null,
        $onkeypress=null,
        $accept=null,
        $checked=null,
        $wireModel = null,
        $wireKeydown = null,
        $wireChange = null
    )
    {
        $this->type = $type;
        $this->required = $required;
        $this->name = $name;
        $this->id = $id;
        $this->value = $value;
        $this->label = $label;
        $this->disabled = $disabled;
        $this->readonly = $readonly;
        $this->expressions = $expressions;
        $this->maxlength = $maxlength;
        $this->minlength = $minlength;
        $this->max = $max;
        $this->min = $min;
        $this->placeholder = $placeholder;
        $this->onchange = $onchange;
        $this->onclick = $onclick;
        $this->oninput = $oninput;
        $this->onkeypress = $onkeypress;
        $this->accept = $accept;
        $this->checked = $checked;
        $this->wireModel = $wireModel;
        $this->wireKeydown = $wireKeydown;
        $this->wireChange = $wireChange;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.forms.input');
    }
}
