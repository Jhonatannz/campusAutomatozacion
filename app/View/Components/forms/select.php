<?php

namespace App\View\Components\forms;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class select extends Component
{
    public $id;
    public $name;
    public $options;
    public $label;
    public $required;
    public $disabled;
    public $readonly;
    public $onchange;
    public $onfocus;
    public $multiple;
    public $expressions;
    public $valueKey;
    public $labelKey;
    public $wireModel;
    public $wireChange;

   /**
     * Create a new component instance.
     * 
     * @param string|null $id      El ID del elemento <select>.
     * @param string|null $name    El nombre del elemento <select>.
     * @param array|null $options  Las opciones del elemento <select>.
     * @param string|null $label   El texto del label asociado al <select>.
     * @param bool|null $required  Indica si el <select> es requerido.
     * @param bool|null $disabled  Indica si el <select> está deshabilitado.
     * @param bool|null $readonly  Indica si el <select> es de solo lectura.
     * @param string|null $onchange  El evento onChange del <select>.
     * @param string|null $onfocus  El evento onFocus del <select>.
     * @param bool|null $multiple  Indica si se permite seleccionar múltiples opciones.
     * @param string|null $expressions  Expresiones para validación del select.
     * @param string $valueKey Nombre de la clave para el valor de la opción
     * @param string $labelKey Nombre de la clave para la etiqueta de la opción
     */
    public function __construct(
        $id = null,
        $name = null,
        $options = null,
        $label = null,
        $required=null,
        $disabled=null,
        $readonly=null,
        $onchange=null,
        $onfocus=null,
        $multiple=null,
        $expressions=null,
        $valueKey = 'value',
        $labelKey = 'label',
        $wireModel = null,
        $wireChange = null
        )
    {
        $this->id = $id;
        $this->name = $name;
        $this->options = $options;
        $this->label = $label;
        $this->required = $required;
        $this->disabled = $disabled;
        $this->readonly = $readonly;
        $this->onchange = $onchange;
        $this->onfocus = $onfocus;
        $this->multiple = $multiple;
        $this->expressions = $expressions;
        $this->valueKey = $valueKey;
        $this->labelKey = $labelKey;
        $this->wireModel = $wireModel;
        $this->wireChange = $wireChange;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.forms.select');
    }
}
