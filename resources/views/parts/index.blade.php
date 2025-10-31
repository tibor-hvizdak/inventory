<!DOCTYPE html>
<html>
<head>
    <title>Diely</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Zoznam dielov</h1>

<a href="{{ route('parts.create') }}" class="btn btn-success mb-3">+ Pridať diel</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Názov</th>
            <th>Sériové číslo</th>
            <th>Auto</th>
            <th>Akcie</th>
        </tr>
    </thead>
    <tbody>
        @forelse($parts as $part)
            <tr>
                <td>{{ $part->name }}</td>
                <td>{{ $part->serialnumber }}</td>
                <td>{{ $part->car->name ?? '-' }}</td>
                <td>
                    <a href="{{ route('parts.edit', $part) }}" class="btn btn-warning btn-sm">Upraviť</a>
                    <form action="{{ route('parts.destroy', $part) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Vymazať</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center">Žiadne diely</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('cars.index') }}" class="btn btn-secondary">← Späť na autá</a>

</body>
</html>