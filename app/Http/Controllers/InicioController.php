<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index(){
        echo "Hola desde el controlador InicioController y su metodo index";
    }

    public function nombre(){
        echo "Hola mi nombre es Jhonathan";
    }

    public function apellidoPaterno(){
        echo "Mi apellido paterno es Suri";
    }

    public function apellidoMaterno(){
        echo "Mi apellido materno es Villarpando";
    }

    public function apodo(){
        echo "Mi apodo es Steve";
    }
}