<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use function PHPUnit\Framework\fileExists;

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

    public function greetClient($name)
    {

        return response()->json(
            [
                'message' => 'Ola, '.ucfirst($name).'! Seja bem-vindo a nossa API laravel',
            ]
        );

    }

    public function sum(Request $request)
    {

        $value1 = $request->input('value1');
        $value2 = $request->input('value2');
        $sum = $value1 + $value2;

        return response()->json(
            [
                'message' => "{$value1} + {$value2} = {$sum}",
            ]
        );
    }

    public function storeContact(Request $request)
    {

        $name = $request->input('name');
        $email = $request->input('email');

        $newContact = [
            'name' => $name,
            'email' => $email,
        ];

        file_put_contents(storage_path('contacts.txt'), json_encode($newContact).PHP_EOL, FILE_APPEND);

        return response()->json(
            [
                'message' => "Contato {$name} com o email {$email} armazenado com sucesso.",
            ]
        );
    }

    public function getContacts()
    {

        $contactsFile = storage_path('contacts.txt');

        if (! file_exists($contactsFile)) {
            return response()->json(
                [
                    'status' => 'error',
                    'message' => 'Nenhum contato encontrado',
                ]
            );
        }

        $file = fopen($contactsFile, 'r');
        $contacts = [];
        while (($line = fgets($file)) != false) {
            $contacts[] = json_decode($line, true);
        }
        fclose($file);

        return response()->json(
            [
                'status' => 'success',
                'contacts' => $contacts,
            ]
        );

    }

    public function clearContacts()
    {

        $contactsFile = storage_path('contacts.txt');

        if (file_exists($contactsFile)) {

            unlink($contactsFile);

            return response()->json(
                [
                    'message' => 'Todos os contatos foram removidos com sucesso.',
                ]
            );
        }

		return response()->json(
                [
                    'message' => 'Não existiam contatos para remover.',
                ]
            );
    }
}
