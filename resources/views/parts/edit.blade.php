<!DOCTYPE html>
<html>
<head>
    <title>Upraviť diel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Upraviť diel</h1>

<form action="{{ route('parts.update', $part) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Názov</label>
        <input type="text" name="name" class="form-control" value="{{ $part->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Sériové číslo</label>
        <input type="text" name="serialnumber" class="form-control" value="{{ $part->serialnumber }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Auto</label>
        <select name="car_id" class="form-select" required>
            @foreach ($cars as $car)
                <option value="{{ $car->id }}" {{ $part->car_id == $car->id ? 'selected' : '' }}>
                    {{ $car->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Uložiť zmeny</button>
    <a href="{{ route('parts.index') }}" class="btn btn-secondary">Späť</a>
</form>

</body>
</html>