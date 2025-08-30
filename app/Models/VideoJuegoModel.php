<?php
namespace App\Models;

class VideoJuegoModel{
 public $Id;
 public $Nombre;
 public $Desarrollador;
 public $AnioLanzamiento;
 public $Plataforma;
 public $Precio;
public $Clasificacion;
 public function ObtenerTodos(){
    
    $j1= new VideoJuegoModel();
    $j1 -> Id = 1;
    $j1 -> Nombre = 'Crash Bandicoot N.  Sane Triology';
    $j1 -> Desarrollador = 'Vivarious Visions / Activision';
    $j1 -> AnioPublicacion = 2017;
    $j1 -> Plataforma = 'PlayStation 4, Xbox One, Nintendo Switch, PC';
    $j1 -> Precio = '99.99 U$D';
    $j1 -> Clasificacion = 'Plataformas / aventura'

    $j2 = new VideoJuegoModel();
    $j2 -> Id = 2;
    $j2 -> Nombre = 'God of War Ragnarok';
    $j2 -> Desarrollador = 'Santa Monica Studio';
    $j2 -> AnioPublicacion = 2022;
    $j2 -> Plataforma = 'PlayStation 5';
    $j2 -> Precio = '69.99 U$D'; 
    $j2 -> Clasificacion = 'Accion / Aventura';

    $j3 = new VideoJuegoModel();
    $j3 -> Id = 3;
    $j3 -> Nombre = 'Astro Bot' ;
    $j3 -> Desarrollador = 'Team Asobu';
    $j3 -> AnioPublicacion = '2024';
    $j3 -> Plataforma = 'PlayStation 5';
    $j3 -> Precio = '69.99 U$D';
    $j3 -> Clasificacion = 'Plataformas';
    
    $j4= new VideoJuegoModel();
    $j4 -> Id = 1;
    $j4 -> Nombre = 'The Last of Us';
    $j4 -> Desarrollador = 'Naughty Dog';
    $j4 -> AnioPublicacion = 2013;
    $j4 -> Plataforma = 'PlayStation 3';
    $j4 -> Precio = '59.99 U$D';
    $j4 -> Clasificacion = 'Accion / aventura'

     $juegos = [$j1, $j2, $j3, $j4];
        return $juegos;
 }

}
