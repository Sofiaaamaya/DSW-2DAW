<?php

Class PeliculaControlador{


    static function pintar()
    {
        $contenido = '';
        
        switch(Campo::val('oper'))
        {
            case 'cons':
                
                $contenido = self::cons();
            break;
            case 'modi':
                $contenido = self::modi();
            break;
            case 'baja':
                $contenido = self::baja();
            break;
            case 'alta':
                $contenido = self::alta();
            break;
            default:
                $contenido = self::listado();
            break;


        }



        return $contenido;
    }

//////////////////////////////////////////
    static function inicializar_elementos()
    {
        $paso               = new Hidden(['nombre' => 'paso']);
        $identificador      = new Hidden(['nombre' => 'id']);
        $titulo             = new Text(['nombre'=>'titulo']);
        $director           = new Text(['nombre'=>'director']);
        $fecha_estreno      = new Date(['nombre'=>'fecha_estreno']);
        $genero             = new Select([
                                    'nombre'=>'genero',
                                    'options'=> [
                                      'accion'=>'accion',
                                      'comedia'=>'comedia',
                                      'terror'=>'terror',
                                      'Drama'=>'Drama'                                      
                                      ]]);

        $disponible         = new Radio(['nombre'=>'disponible',
                                        'options'=>[
                                          '0'=>'Disponible',
                                          '1'=>'No disponible'
                                        ]                                    
        ]);

        Formulario::cargar_elemento($paso);
        Formulario::cargar_elemento($identificador);
        Formulario::cargar_elemento($titulo);
        Formulario::cargar_elemento($director);
        Formulario::cargar_elemento($fecha_estreno);
        Formulario::cargar_elemento($genero);
        Formulario::cargar_elemento($disponible);
    }


////////////////////////////////////////////////////
    static function cons()
    {
        define("OPERACION", 'Consulta');

        $pelicula = new Pelicula();
        
        $registro = $pelicula->recuperar(Campo::val('id'));

        Formulario::sincro__form_bbdd($registro);

    
        self::inicializar_elementos();

        Formulario::disabled(" disabled=\"disabled\" ");


        Formulario::cabecera(Template::volver('/peliculas/listado/0', OPERACION ." de peliculas"));
        

        return Formulario::pintar('/peliculas/'.Campo::val('oper'));

    }
    static function modi()
    {
        
    }
    static function baja()
    {
      define("OPERACION",'Baja');

      $pelicula = new Pelicula();

      self::inicializar_elementos();

      Formulario::cabecera(Template::volver('/peliculas/listado/0',OPERACION . ' de peliculas'));

      if(Campo::val('paso') == '1'){
        $pelicula->eliminar(Campo::val('id'));

        ob_clean();
        header("Location: /peliculas/listado/0");
        exit;
      }

      $registro = $pelicula->recuperar(Campo::val('id'));
      Formulario::sincro__form_bbdd($registro);
      Formulario::disabled(" disabled = \"disabled\" ");
      Campo::val('paso',1);

      return Formulario::pintar('/peliculas/baja',true,false);
    }
    static function alta()
    {
      define("OPERACION",'Alta');
      
      self::inicializar_elementos();

      Formulario::cabecera(Template::volver('/peliculas/listado/0',OPERACION. ' de peliculas'));

      $mensaje_exito = false;
      $boton = true;
      
      if(Campo::val('paso') == '1'){

        if(!Formulario::validacion()){

          $pelicula = new Pelicula();

          $datos_insertar = [];

          $datos_insertar['titulo'] = Campo::val('titulo');
          $datos_insertar['director'] = Campo::val('director');
          $datos_insertar['fecha_estreno'] = Campo::val('fecha_estreno');
          $datos_insertar['genero'] = Campo::val('genero');
          $datos_insertar['disponible'] = Campo::val('disponible');

          $pelicula->insertar($datos_insertar);

          $mensaje_exito = true;
          $boton = false;
          Formulario::disabled(" disabled = \"disabled\" ");

          }
        }
        else {
          Campo::val('paso',1);
          }
          return Formulario::pintar('/peliculas/alta',$boton,$mensaje_exito);
    }
    static function listado()
    {
        $contenido = '';

        $pelicula = new Pelicula();


        $datos_peliculas = $pelicula->listado([
            'limit'  => TOTAL_PAGINAS_LISTADO
            ,'offset' => Campo::val('pagina') * TOTAL_PAGINAS_LISTADO

        ]);

        $registros       = $datos_peliculas['registros'];
        $total_registros = $datos_peliculas['total_registros'];

                

        $contenido = "
            <a href=\"/peliculas/alta\" class=\"theme-primary btn-solid btn-styled\">
                ". Idioma::lit('alta_pelicula') ." <i class=\"bi bi-plus-lg\"></i>
            </a>
            
            <table style=\"margin-top:15px\" class=\"table\">
                <thead>
                    <tr>
                        <th scope=\"col\">#</th>
                        <th scope=\"col\">ID</th>
                        <th scope=\"col\">". Idioma::lit('titulo') ."</th>
                        <th scope=\"col\">". Idioma::lit('director') ."</th>
                        <th scope=\"col\">". Idioma::lit('fecha_estreno') ."</th>
                        <th scope=\"col\">". Idioma::lit('genero') ."</th>
                        <th scope=\"col\">". Idioma::lit('disponible') ."</th>
                    </tr>
                </thead>
                <tbody>
        ";




        foreach($registros as $id => $registro)
        {

            $modificacion = "<a class=\"btn-solid theme-success\" href=\"/peliculas/modi/{$registro['id']}\"><i class=\"bi bi-pencil-square\"></i></a>";
            $baja         = "<a class=\"btn-solid theme-danger\" href=\"/peliculas/baja/{$registro['id']}\"><i class=\"bi bi-trash\"></i></a>";
            $consultar    = "<a class=\"btn-solid theme-warning\" href=\"/peliculas/cons/{$registro['id']}\"><i class=\"bi bi-search\"></i></a>";
            $disponible = $registro['disponible'] == 1 ? 'Disponible': 'No Disponible';
            $contenido .= "
                <tr>
                    <td>{$consultar} {$modificacion} {$baja}</td>
                    <td>".$registro['id']."</td>
                    <td>".$registro['titulo']."</td>
                    <td>".$registro['director']."</td>
                    <td>".formato_DDMMAAAA($registro['fecha_estreno'])."</td>
                    <td>".$registro['genero']."</td>
                    <td>{$disponible}</td>
                </tr>
            
            
            ";
            
        }

        $url_anterior = '';
        if (Campo::val('pagina') != "0")
        {   $pagina_anterior = Campo::val('pagina') - 1;
            $url_anterior = "<li class=\"page-item\"><a class=\"page-link\" href=\"/peliculas/listado/{$pagina_anterior}\">".Idioma::lit('anterior')."</a></li>";
        }



        $url_siguiente = '';

        if($total_registros > ((Campo::val('pagina') + 1) * TOTAL_PAGINAS_LISTADO))
        {
            $pagina_siguiente = Campo::val('pagina') + 1;
            $url_siguiente = "<li class=\"page-item\"><a class=\"page-link\" href=\"/peliculas/listado/{$pagina_siguiente}\">".Idioma::lit('siguiente')."</a></li>";
        }


        $contenido .= "
            </tbody>
        </table>
        <nav aria-label=\"Page navigation example\">
        <ul class=\"pagination\">
            {$url_anterior}
            {$url_siguiente}
            
        </ul>
        </nav>
        ";

        return $contenido;
        
    }


}