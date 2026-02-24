@extends('layouts.admin')
@section('content')
        <div class="content">
            <div class="content-title">
                <h1 class="page-title"> Detalhes do Usuário</h1>
                <a href="{{route('user.index')}}" class="bnt-primary">Listar</a>
            </div>

            <x-alert/>

            <form class="form-container">
                @csrf
                <h2>Informações do usuário {{ $user->name }}</h2>
                <div style="justify-self:end; margin: 10px 0">
                    <a href="{{ route('user.generate-pdf', ['user' => $user->id]) }}" class="bnt-info">GerarPDF</a>
                    <a href="{{ route('user.edit', ['user' => $user->id]) }}" class="bnt-warning">Editar</a>
                    <a href="{{ route('user.edit-senha', ['user' => $user->id]) }}" class="bnt-warning">Editar senha</a>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="id">ID: </label>
                    <input
                        class="form-input"
                        type="text"
                        name="id"
                        id="id"
                        value="{{old('id', $user->id)}}"
                        disabled>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="name">Nome: </label>
                    <input
                        class="form-input"
                        type="text"
                        name="name"
                        id="name"
                        value="{{old('name', $user->name)}}"
                        disabled>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">E-mail: </label>
                    <input
                        class="form-input"
                        type="email"
                        name="email"
                        id="email"
                        value="{{old('email', $user->email)}}"
                        disabled>
                </div>

                <div class="mb-4">
                    <div style="display: flex; gap: 65px">
                        <label for="created_at" class="form-label">Data da criação: </label>
                        <label for="updated_at" class="form-label">Ultima atualização: </label>
                    </div>
                    <div style="margin: 10px 0 0 0;">
                        <span class="form-input"> {{\Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i:s')}} </span>
                        <span class="form-input"> {{\Carbon\Carbon::parse($user->updated_at)->format('d/m/Y H:i:s')}} </span>
                    </div>
                </div>
            </form>
            <div style="margin-top: 15px;">
                <x-delButton :user="$user" />
            </div>
        </div>
@endsection

