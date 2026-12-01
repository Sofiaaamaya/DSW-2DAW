<?php
class Select extends Elemento {

  function __construct($datos=[])
  {
    $datos['type'] = 'select';
    $datos['options'] = $datos['options'] ?? [];
    parent::__construct($datos);
  }

  function pintar()
  {
    $this->previo_pintar();
    $valor_seleccionado = (string) Campo::val($this->nombre);
    $opciones = '';

    foreach ($this->options as $valor => $etiqueta)
    {
      $valor = (string) $valor;
      $etiqueta = (string) $etiqueta;
      $seleccionado = $valor === $valor_seleccionado ? ' selected="selected"' : '';

      $opciones .= '<option value="' . htmlspecialchars($valor) . '"' . $seleccionado . '>'
          . htmlspecialchars($etiqueta)
          . '</option>';
    }

    return "
      {$this->previo_envoltorio}
      <select {$this->disabled} name=\"" . htmlspecialchars($this->nombre) . "\" id=\"id" . htmlspecialchars($this->nombre) . "\" class=\"" . htmlspecialchars($this->style) . " form-select\">
        {$opciones}
      </select>
      {$this->literal_error}
      {$this->post_envoltorio}
    ";
  }

  function validar()
  {
    $valor = Campo::val($this->nombre);

    if (is_array($valor) || $valor == null )
    {
      $this->error = true;
      Formulario::$numero_errores++;
      return;
    }
    $valor = (string) $valor;
    if($valor === '' || !isset($this->options[$valor]))
    {
      $this->error = true;
      Formulario::$numero_errores++;
      return;
    }
  }
}