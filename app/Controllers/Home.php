<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Hola Universidad Mariano Galvez',
            'mensaje' => 'Está es mi vista personalizada usando el view Renderer.'
        ];

        return view('home_view', $data);
    }
}
