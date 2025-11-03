<head><link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<h1>Ajouter un étudiant</h1>

<form action="{{ route('etudiants.store') }}" method="POST">
    @csrf
    Nom: <input type="text" name="nom"><br>
    Email: <input type="email" name="email"><br>
    Téléphone: <input type="text" name="telephone"><br>
    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('etudiants.index') }}">⬅️ Retour</a>
