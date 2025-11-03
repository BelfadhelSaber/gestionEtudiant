<!DOCTYPE html>
<html>
<head>
    <title>Liste des étudiants</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
    <h1>Liste des étudiants</h1>

    <a href="{{ route('etudiants.create') }}">➕ Ajouter un étudiant</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>

        @foreach($etudiants as $e)
        <tr>
            <td>{{ $e->id }}</td>
            <td>{{ $e->nom }}</td>
            <td>{{ $e->email }}</td>
            <td>{{ $e->telephone }}</td>
            <td>
                <a href="{{ route('etudiants.edit', $e->id) }}">✏️ Modifier</a>
                <form action="{{ route('etudiants.destroy', $e->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer ?')">🗑️ Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
