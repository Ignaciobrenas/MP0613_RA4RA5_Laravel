<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies List</title>

    <!-- Add Bootstrap CSS link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Include any additional stylesheets or scripts here -->
</head>

<body class="container">

    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul>
        <li><a href=/filmout/oldFilms>Pelis antiguas</a></li>
        <li><a href=/filmout/newFilms>Pelis nuevas</a></li>

        <li><a href="/filmout/filmsByYear">Pelis por año</a></li>
        <li><a href="/filmout/filmsByGenre">Pelis por género</a></li>
        <li><a href="/filmout/sortFilms">Pelis ordenadas por año</a></li>
        <li><a href="/filmout/countFilms">Contador de pelis</a></li>
    </ul>

    <h2 id="create-film-heading" class="mt-4">Añadir Película</h2>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('createFilm') }}" method="POST" aria-labelledby="create-film-heading" class="mb-4">
        @csrf

        <div class="form-group">
            <label for="name">Nombre:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="year">Año:</label>
            <input type="number" id="year" name="year" value="{{ old('year') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="genre">Género:</label>
            <input type="text" id="genre" name="genre" value="{{ old('genre') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="country">País:</label>
            <input type="text" id="country" name="country" value="{{ old('country') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="duration">Duración:</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="img_url">Imagen URL:</label>
            <input type="text" id="img_url" name="img_url" value="{{ old('img_url') }}" class="form-control" autocorrect="off" autocapitalize="none" spellcheck="false" required>
        </div>

        
        <button type="submit" class="btn btn-primary">Enviar</button>


    </form>

    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Include any additional HTML or Blade directives here -->
</body>

</html>
