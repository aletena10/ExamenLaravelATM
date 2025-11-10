<!DOCTYPE html>
<html>
<head>
    <title>Categorías - ATM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="mb-4">Categorías</h1>

    <form action="/categorias" method="POST" class="card p-3 mb-4">
        @csrf
        <div class="input-group">
            <input type="text" name="name" class="form-control" placeholder="Nombre (obligatorio)" required>
            <button class="btn btn-success">Guardar</button>
        </div>
        @error('name') <small class="text-danger d-block">{{ $message }}</small> @enderror
    </form>

    <table class="table table-hover">
        <thead class="table-dark">
            <tr><th>ID</th><th>Nombre</th><th>Creado</th></tr>
        </thead>
        <tbody>
            @forelse($categorias as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">No hay categorías</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>