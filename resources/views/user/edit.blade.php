@extends('layouts.admin')
@section('content')
        <div class="content">
            <div class="content-title">
                <h1 class="page-title"> Editar Usuário</h1>
                <span>
                    <a href="{{route('user.index')}}" class="bnt-primary">Listar</a>
                    <a href="{{ route('user.show', ['user' => $user->id]) }}" class="bnt-info">Visualizar</a>
                </span>
            </div>

            <x-alert/>

            <form action="{{route('user.update', ['user' => $user->id])}}" method="POST" class="form-container">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label" for="name">Nome: </label>
                    <input
                        class="form-input"
                        type="text"
                        name="name"
                        id="name"
                        placeholder="Nome completo"
                        value="{{old('name', $user->name)}}">
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">E-mail: </label>
                    <input
                        class="form-input"
                        type="email"
                        name="email"
                        id="email"
                        placeholder="melhor@email.com"
                        value="{{old('email', $user->email)}}">
                </div>

                <button type="submit" class="bnt-warning">Salvar</button>
            </form>
        </div>
@endsection

