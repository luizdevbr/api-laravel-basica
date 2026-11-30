<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    public function welcome()
    {

        return response()->json(
            [
                'message' => 'Bem-vindo a API criada com Laravel.',
            ]
        );

    }

    public function currentTime()
    {

        return response()->json(
            [
                'message' => 'Hora atual do servidor: '.now()->toTimeString(),
            ]
        );

    }

    public function currentDate()
    {

        return response()->json(
            [
                'message' => 'Data atual do servidor: '.now()->toDateString(),
            ]
        );

    }

    public function greetClient($name){
        
		return response()->json(
			[
				'message' => 'Ola, ' . ucfirst($name) . '! Seja bem-vindo a nossa API laravel'
			]
		);

    }
}
