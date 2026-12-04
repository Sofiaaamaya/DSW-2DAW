<?php
Class Radio extends Elemento{

function __construct($datos=[])
    {
      $datos['type'] = 'radio';
      $datos['options'] = $datos['options'] ?? [];

      parent::__construct($datos);
    }

    function pintar(){
      $this->previo_pintar();
      $html = $this->previo_envoltorio;

      foreach($this->options as $valor => $texto){
        $checked = 
            Campo::val($this->nombre) == $valor ? ' checked="checked" '
            : '';

        $html .= "
          <div class='form-check'>
            <input
              {$this->disabled}
              class='form-check-input'
              type='radio'
              name='{$this->nombre}'
              value='{$valor}'
              {$checked}
            >
            <label class='form-check-label'>
              {$texto}
            </label>
          </div>
        ";
      }

      $html .= $this->literal_error;
      $html .= $this->post_envoltorio;

      return $html;

    }

    function validar()
    {
      if(empty(Campo::val($this->nombre))){
        $this->error = true;
        Formulario::$numero_errores++;
      }
    }

}