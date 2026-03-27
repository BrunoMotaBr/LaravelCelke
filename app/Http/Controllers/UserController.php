<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Mail\UserPdfMail;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Message;

class UserController extends Controller
{
    public function create(){
        return view('user.create');
    }

    public function store(UserRequest $request){
        try
        {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password
            ]);

            return redirect()->route('user.show', ['user' => $user])->with('sucess',
                'Usuário cadastrado com sucesso!');
        }catch(Exception $e){
            return back()->withInput()->with('error',
                'Usuário não cadastrado!');
        }

    }
    public function index(Request $request){

        $users = User::when(
            $request->filled('name'), // oque esta no name do input
            fn($query) =>
            $query->whereLike('name', '%' . $request->name . '%')
        )
        ->when(
            $request->filled('email'),
            fn($query)=>
            $query->whereLike('email', '%' . $request->email .'%')
        )
        ->when(
            $request->filled('start_date_registration'),
            fn($query)=>
            $query->where('created_at', '>=',
            Carbon::parse($request->start_date_registration))
        )
        ->when(
            $request->filled('end_date_registration'),
            fn($query)=>
            $query->where('created_at', '<=',
            Carbon::parse($request->end_date_registration))
        )
        ->orderByDesc('id')
        ->paginate(5)
        ->withQueryString();

        return view('user.index', [
            'users' => $users,
            'name' => $request->name,
            'email' => $request->email,
            'start_date_registration' => $request->start_date_registration,
            'end_date_registration' => $request->end_date_registration,
        ]);
    }

    public function edit(User $user){
        return view('user.edit', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user){
        try
        {
            $user -> update(
                [
                    'name' => $request -> name,
                    'email' => $request -> email,
                ]
            );
            return redirect()->route('user.show', ['user' => $user])->with('sucess',
                'Usuário editado com sucesso!');
        }
        catch(Exception $e)
        {
            return back()->withInput()->with('error',
                'Usuário não editado!');
        }
    }

    public function editSenha(User $user){
        return view('user.edit-senha', ['user' => $user]);
    }

    public function updateSenha(UserRequest $request, User $user){
        try
        {
            $user -> update(
                [
                    'password' => $request -> password
                ]
            );
            return redirect()->route('user.show', ['user' => $user])->with('sucess',
                'Senha editada com sucesso!');
        }
        catch(Exception $e)
        {
            return back()->withInput()->with('error',
                'Senha não editada!');
        }
    }

    public function show(User $user){
        return view('user.show', ['user' => $user]);
    }

    public function del(User $user){
        try
        {
            $user -> delete();
            return redirect()->route('user.index', ['user' => $user])->with('sucess',
                'Usuário excluido com sucesso!');
        }
        catch(Exception $e)
        {
            return redirect()->route('user.index')->withInput()->with('error',
                'Usuário não apagado erro interno!');
        }
    }

    public function generatePDF(User $user)
    {
        try
        {
            $pdf = Pdf::loadView('user.gerar-pdf', ['user' => $user])->setPaper('a4', 'portrait');

            $pdfPath = storage_path("app/public/view_user_{$user->id}.pdf");
            $pdf->save($pdfPath);

            Mail::to($user->email)->send(new UserPdfMail($pdfPath, $user));
            if(file_exists($pdfPath)){
                unlink($pdfPath);
            }

            return redirect()->route('user.show', ['user' => $user])->with('sucess',
                'E-mail enviado com sucesso!');
        }
        catch(Exception $e)
        {
            return redirect()->route('user.show', ['user' => $user->id])->withInput()->with('error',
                'E-mail não enviado. Erro interno!');
        }

    }

    public function generatePDFUsers(Request $request)
    {
        try
        {
            $users = User::when(
                $request->filled('name'),
                fn($query) =>
                $query->whereLike('name', '%' . $request->name . '%')
            )
            ->when(
                $request->filled('email'),
                fn($query)=>
                $query->whereLike('email', '%' . $request->email .'%')
            )
            ->when(
                $request->filled('start_date_registration'),
                fn($query)=>
                $query->where('created_at', '>=',
                Carbon::parse($request->start_date_registration))
            )
            ->when(
                $request->filled('end_date_registration'),
                fn($query)=>
                $query->where('created_at', '<=',
                Carbon::parse($request->end_date_registration))
            )
            ->orderByDesc('name')
            ->get();

            if($users->count('id') > 2){
                return redirect()->route('user.index',
                [
                    'users' => $users,
                    'name' => $request->name,
                    'email' => $request->email,
                    'start_date_registration' => $request->start_date_registration,
                    'end_date_registration' => $request->end_date_registration,
                ])->with('error',
                    'PDF não gerado erro interno limite ultrapassado!');
            }

            $pdf = Pdf::loadView('user.gerar-pdf-users', ['users'=>$users])
            ->setPaper('a4', 'portrait');

            return $pdf->download("lista_de_usuarios.pdf");
        }
        catch(Exception $e)
        {
            return redirect()->route('user.index',
                [
                    'users' => $users,
                    'name' => $request->name,
                    'email' => $request->email,
                    'start_date_registration' => $request->start_date_registration,
                    'end_date_registration' => $request->end_date_registration,
                ])->with('error',
                'PDF não gerado erro interno!');
        }
    }

    public function generateCSVUsers(Request $request){
        try
        {
            $users = User::when(
                $request->filled('name'),
                fn($query) =>
                $query->whereLike('name', '%' . $request->name . '%')
            )
            ->when(
                $request->filled('email'),
                fn($query)=>
                $query->whereLike('email', '%' . $request->email .'%')
            )
            ->when(
                $request->filled('start_date_registration'),
                fn($query)=>
                $query->where('created_at', '>=',
                Carbon::parse($request->start_date_registration))
            )
            ->when(
                $request->filled('end_date_registration'),
                fn($query)=>
                $query->where('created_at', '<=',
                Carbon::parse($request->end_date_registration))
            )
            ->orderByDesc('name')
            ->get();

            if($users->count('id') > 2){
                throw new Exception() . "E";
            }
            $csvFileName = tempnam(sys_get_temp_dir(), 'csv_' . Str::ulid());

            $openFile = fopen($csvFileName, 'w');

            $header = ['id', 'Nome', 'E-mail', 'Data de Cadastro'];

            fputcsv($openFile, $header, ';');

            foreach($users as $user){
                $userArray = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'created_at' => \Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i:s')
                ];
                fputcsv($openFile, $userArray, ';');
            }
            fclose($openFile);

            return response()->download($csvFileName, 'lista_de_usuarios_' . Str::ulid() . '.csv');
        }
        catch(Exception $e)
        {
            return redirect()->route('user.index',
                [
                    'users' => $users,
                    'name' => $request->name,
                    'email' => $request->email,
                    'start_date_registration' => $request->start_date_registration,
                    'end_date_registration' => $request->end_date_registration,
                ])->with('error',
                'CSV não gerado erro interno!');
        }
    }
}
