<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Celke</title>
</head>
<body>
    <p>Olá, {{$user->name}}</p>

    <p>Bem vindo ao sistema</p>

    <p>Seu login: <strong>{{$user->email}}</strong></p>
    <p>Sua senha: <strong>{{ $password }}</strong></p>
</body>
</html>
