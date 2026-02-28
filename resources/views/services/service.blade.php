<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Bienvenue dans la page service</h1>
    <h2>Nos Services </h2>

    @foreach($services as $service)
        <div>
            <h3>Nom du services : {{ $service->nom }}</h3>
            <p>Sa description : {{ $service->description }}</p>
            <strong> Prix : {{ $service->prix }} MAD</strong><br><br>
            <a href="/reservation/{{ $service->id }}">
                <button type="button">Réserver</button>
            </a>
        </div>
    @endforeach


</body>

</html>