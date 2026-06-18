<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class WelcomeController extends Controller
{
    // metodo para mostrar la vista de bienvenida
    //
    public function inicio(){
        //puede ser acceecidos desde las rutas
        $nombre = $this->getNombre();
        
        return view('welcome' ,[
            'nombre' => $nombre
        ]);
    }

    // solamente desde se acceden desde el controlador
    //no pueden ser accedidos desde las rutas
    private function getNombre(){
        return "Endrik";
    }

    protected function herencia(){
        return "Hola soy el padre";
    }

    public function getUsers(){
        $usuarios = User::all();
        //obtiene todos los usuarios de la base de datos y los devuelve a la vista
    }

    foreach($usuarios as $usuario){
        $nombre = $usuario->nombre;
        $nombre = $usuario['nombre'];
    }


}