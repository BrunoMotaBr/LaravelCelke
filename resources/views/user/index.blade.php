@extends('layouts.admin')
@section('content')
        <div class="content">
            <div class="content-title">
                <h1 class="page-title"> Listar Usuário</h1>
                <div>
                    <a href="{{ route('user.create') }}" class="btn-sucess">Cadastrar</a>
                    <a href="{{
                        url('gerar-pdf-usuarios') .
                        (request()->getQueryString() ? '?' .
                        request()->getQueryString() : '')}}"
                        class="bnt-warning">Gerar PDF</a>
                    <a href="{{
                        url('gerar-csv-usuarios') .
                        (request()->getQueryString() ? '?' .
                        request()->getQueryString() : '')}}"
                        class="btn-sucess">Gerar CSV</a>
                </div>
            </div>
            <x-alert/>

            <form class="pb-3 grid xl:grid-cols-5 md:grid-cols-2 gap-2 items-end" action="{{ route('user.import-csv-users') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label class="form-input cursor-pointer flex items-center justify-center bg-white text-gray-700 hover:bg-blue-50">
                    <span>Escolher arquivo</span>
                    <input type="file" name="file" id="file" class="hidden" accept=".csv">
                </label>

                <button type="submit" class="btn-sucess">Importar</button>
            </form>

            <form class="pb-3 grid xl:grid-cols-5 md:grid-cols-2 gap-2 items-end">

                <input class="form-input bg-white" type="text" name="name" id="name" placeholder="Digite o nome" value="{{ $name }}">
                <input class="form-input bg-white" type="text" name="email" id="email" placeholder="Digite o e-mail" value="{{ $email }}">

                <input class="form-input bg-white" type="datetime-local" name="start_date_registration" value="{{ $start_date_registration }}">
                <input class="form-input bg-white" type="datetime-local" name="end_date_registration" value="{{ $end_date_registration }}">

                <div class="flex gap-1">
                    <button type="submit" class="bnt-info">
                        <span>Pesquisar</span>
                    </button>
                    <a href="{{ route('user.index') }}" class="bnt-warning">Limpar</a>
                </div>
            </form>

            <div class='table-container'>
                <table class="table">
                    <thead>
                        <tr class="table-header">
                            <th class="table-header">ID</th>
                            <th class="table-header">Nome</th>
                            <th class="table-header">Email</th>
                            <th class="table-header center">Acões</th>
                        </tr>
                    </thead>
                    <tbody class="table-body">
                        @forelse($users as $user)
                            <tr class="table-row">
                                <td class="table-cell">{{$user->id}}</td>
                                <td class="table-cell">{{$user->name}}</td>
                                <td class="table-cell">{{$user->email}}</td>
                                <td class="table-actions">
                                    <a href="{{ route('user.show', ['user' => $user->id]) }}" class="bnt-info">Visualizar</a>
                                    <a href="{{ route('user.edit', ['user' => $user->id]) }}" class="bnt-warning">Editar</a>
                                    <x-delButton :user="$user" />
                                </td>
                            </tr>
                        @empty
                        <div class="alert-error">
                            Nenhum usuário encontrado
                        </div>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                {{ $users->links() }}
            </div>
        </div>
@endsection
