@extends('layouts.admin')
@section('content')
        <div class="content">
            <div class="content-title">
                <h1 class="page-title"> Cadastrar Usuário</h1>
                <a href="{{route('user.index')}}" class="bnt-primary">Listar</a>
            </div>
            <h1>Cadastrar Usuario</h1>

            <x-alert/>

            <form action="{{route('user.store')}}" method="POST" class="form-container">
                @csrf
                <div class="mb-4">
                    <label class="form-label" for="name">Nome: </label>
                    <input
                        class="form-input"
                        type="text"
                        name="name"
                        id="name"
                        placeholder="Nome completo"
                        value="{{old('name')}}">
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">E-mail: </label>
                    <input
                        class="form-input"
                        type="email"
                        name="email"
                        id="email"
                        placeholder="melhor@email.com"
                        value="{{old('email')}}">
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Senha: </label>
                    <input
                        class="form-input"
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Senha com no minimo 6 caracteres"
                        value="{{old('password')}}">
                </div>

                <!--
                    Se quiser add um editor de texto
                    <div class="mb-4">
                    <label class="form-label" for="description">Nome: </label>
                    <textarea
                        class="form-input"
                        name="description"
                        id="summernote"
                        >
                        {{old('description')}}
                    </textarea>
                </div>
                !-->

                <button type="submit" class="btn-sucess">Cadastrar</button>
            </form>
        </div>
@endsection
