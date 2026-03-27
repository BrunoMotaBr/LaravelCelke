<?php

namespace App\Http\Controllers;

use App\Jobs\ImportCSVJob;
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
                'file' => 'required|mimes:csv,txt|max:8192', //8mb
            ],
            [
                'file.required' => "O campo arquivo é obrigatório",
                'file.mimes' => "Arquivo inválido, necessário enviar arquivo CSV.",
                'file.max' => "Tamanho do arquivo execede :max Mb."
            ]
            );

            $fileName = "import-".now()->format("Y-m-d-H-i-s"). ".csv";

            $path = $request->file('file')->storeAs('uploads', $fileName);

            ImportCSVJob::dispatch($path);

            return back()->withInput()->with('sucess','Dados estão sendo importados!');

        }
        catch(Exception $e)
        {
            return back()->withInput()->with('error','Dados não importado!');
        }
    }
}
