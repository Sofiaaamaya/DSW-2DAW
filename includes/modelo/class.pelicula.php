<?php

Class Pelicula extends Modelo{
    public $tabla;


    function __construct()
    {
        $this->tabla = 'peliculas';
    }
}