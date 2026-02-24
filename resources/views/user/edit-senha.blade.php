@extends('layouts.admin')
@section('content')
        <div class="content">
            <div class="content-title">
                <h1 class="page-title"> Editar Senha</h1>
                <span>
                    <a href="{{route('user.index')}}" class="bnt-primary">Listar</a>
                    <a href="{{ route('user.show', ['user' => $user->id]) }}" class="bnt-info">Visualizar</a>
                </span>
            </div>

            <x-alert/>

            <form action="{{route('user.update-senha', ['user' => $user->id])}}" method="POST" class="form-container">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="password" class="form-label">Senha:</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-input"
                        placeholder="Senha com no mínimo 6 caracteres"
                        value="{{ old('password') }}">
                </div>

                <button type="submit" class="bnt-warning">Salvar</button>
            </form>
        </div>
@endsection

