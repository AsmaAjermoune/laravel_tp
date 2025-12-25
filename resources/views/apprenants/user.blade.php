<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bonjour {{$nom}}</h1>
    @for ($i = 0; $i < 10; $i++)
        <p>La valeur actuelle est {{ $i }}</p>
    @endfor



    @foreach ($users as $user)
        @if ($loop->first)
            Ceci est la première itération.
        @endif
        @if ($loop->last)
             Ceci est la dernière itération.
        @endif
        <p>C'est user {{ $user['id'] }}</p>
    @endforeach
</body>
</html>