<head><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>

<h1>Modifier un étudiant</h1>

<form action="{{ route('etudiants.update', $etudiant->id) }}" method="POST">
    @csrf
    @method('PUT')
    Nom: <input type="text" name="nom" value="{{ $etudiant->nom }}"><br>
    Email: <input type="email" name="email" value="{{ $etudiant->email }}"><br>
    Téléphone: <input type="text" name="telephone" value="{{ $etudiant->telephone }}"><br>
    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('etudiants.index') }}">⬅️ Retour</a>
