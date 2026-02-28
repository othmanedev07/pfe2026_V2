<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>Page de réservation</h1>



    <form action="/reservation/store" method="POST">
        @csrf
        <label for="date">Choisisez la date de votre reservation : </label><br>
        <input type="date" id="date" name="date_reservation" required><br><br>
        <label for="heur">Choisisez l'heure de votre rendez-vous </label>
        <input type="time" id="heur" name="heure_reservation" required><br><br>
        <label for="services">Choissisez votre services</label>
        <select name="service_id" required>
            @foreach($services as $service)
                <option value="{{ $service->id }}">
                    {{ $service->nom }} - {{ $service->prix }} MAD
                </option>
            @endforeach
        </select>
        <br><br>
        <label for="matricule">Matricule de votre voiture</label>
        <input type="text" id="matricule" name="matricule" required><br><br>
        <label for="statut">Statut de votre reservation</label>
        <ul key="statut">
            <li>Statut: En attente</li>
        </ul>
        <br><br>

        <button type="submit">Reserver</button>

    </form>
</body>

</html>