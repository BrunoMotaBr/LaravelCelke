<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Celke</title>
</head>
<body style="font-size: 12px;">
    <h2>Usuarios</h2>
    <table style="border-collapse: collapse; width: 100%">
        <thead>
            <tr style="background-color: #AAA">
                <th style="border: 1px solid #ccc">ID</th>
                <th style="border: 1px solid #ccc">Nome</th>
                <th style="border: 1px solid #ccc">E-mail</th>
                <th style="border: 1px solid #ccc">Cadastrado em</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $item)
                <tr>
                    <td style="border: 1px solid #bbb; border-top: none">{{$item->id}}</td>
                    <td style="border: 1px solid #bbb; border-top: none">{{$item->name}}</td>
                    <td style="border: 1px solid #bbb; border-top: none">{{$item->email}}</td>
                    <td style="border: 1px solid #bbb; border-top: none">{{\Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s')}}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="color: #F00">
                        NENHUM USUARIO ENCONTRADO
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
