<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ImportCSVUserController extends Controller
{
    public function importCSVUsers(Request $request){
        try
        {
            $request->validate([
                'file' => 'required|mimes:csv,txt|max:2048',
            ],
            [
                'file.required' => "O campo arquivo é obrigatório",
                'file.mimes' => "Arquivo inválido, necessário enviar arquivo CSV.",
                'file.max' => "Tamanho do arquivo execede :max Mb."
            ]
            );

            $headers = ['name', 'email', 'password'];

            $fileData = array_map('str_getcsv', file($request->file('file')));

            $separator = ';';

            $arrayValues = [];

            $emailsDuplicados = [];

            $numeroDeRegistro = 0;

            foreach($fileData as $row){
                $valores = explode($separator, $row[0]);

                if(count($valores) !== count($headers)){
                    continue;
                }

                $userData = array_combine($headers, $valores);

                $emailExiste = User::where('email', $userData['email'])->exists();


                if($emailExiste)
                {
                    $emailsDuplicados[] = $userData['email'];
                    continue;
                }

                $arrayValues[] = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make(Str::random(7), ['rounds' => 12]),
                    'created_at' => now(),
                    'updated_at' => now()
                ];
                $numeroDeRegistro += 1;
            }

            if(!empty($emailsDuplicados)){
                return back()->withInput()->with('error',
                'Dados não importado. Existem e-mails já cadastrados:
                <br>' . implode(', ', $emailsDuplicados));
            }

            User::insert($arrayValues);
            return back()->withInput()->with('success','Dados importado! <br>
                Quantidade: ' . $numeroDeRegistro);
        }
        catch(Exception $e)
        {
            return back()->withInput()->with('error','Dados não importado!');
        }
    }
}
