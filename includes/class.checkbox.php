<?php
class Checkbox extends Elemento {

  function __construct($datos=[])
  {
    $datos['type'] = 'checkbox';
    parent::__construct($datos);
  }

  function pintar(){
    $checked = '';

    if(Campo::val($this->nombre)){
      $checked = ' checked = \"checked\" ';
    }

    return "
      <div class='form-check'>
        <input
          {$this->disabled}
          type='checked'
          name='{$this->nombre}'
          value='1'
          {$checked}
          class='form-check-input'
        >

        <label class='form-check-label'>
          ".Idioma::lit($this->nombre)."
        </label>

      </div>
    ";
  }
  function validar()
  {
    if(!Campo::val($this->nombre)){
      $this->error = true;
      Formulario::$numero_errores++;
    }
  }
}