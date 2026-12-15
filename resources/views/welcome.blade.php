@extends('layouts.master')

@section('title', 'Movies List')

@section('content')
    <div class="row">
        <div class="col-lg-5 mb-4">
            <section class="card cinema-card h-100" aria-labelledby="catalog-heading">
                <div class="card-header cinema-card-header py-3">
                    <h1 id="catalog-heading" class="h4 mb-0">Lista de Peliculas</h1>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="/filmout/oldFilms" class="list-group-item list-group-item-action catalog-link">
                            <span>Pelis antiguas</span>
                            <span class="badge badge-dark badge-pill">&lt; 2000</span>
                        </a>
                        <a href="/filmout/newFilms" class="list-group-item list-group-item-action catalog-link">
                            <span>Pelis nuevas</span>
                            <span class="badge badge-dark badge-pill">&ge; 2000</span>
                        </a>
                        <a href="/filmout/filmsByYear" class="list-group-item list-group-item-action catalog-link">
                            <span>Pelis por año</span>
                            <span class="badge badge-secondary badge-pill">Año</span>
                        </a>
                        <a href="/filmout/filmsByGenre" class="list-group-item list-group-item-action catalog-link">
                            <span>Pelis por género</span>
                            <span class="badge badge-secondary badge-pill">Género</span>
                        </a>
                        <a href="/filmout/sortFilms" class="list-group-item list-group-item-action catalog-link">
                            <span>Pelis ordenadas por año</span>
                            <span class="badge badge-warning badge-pill">Desc</span>
                        </a>
                        <a href="/filmout/countFilms" class="list-group-item list-group-item-action catalog-link">
                            <span>Contador de pelis</span>
                            <span class="badge badge-info badge-pill">Total</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-7 mb-4">
            <section class="card cinema-card" aria-labelledby="create-film-heading">
                <div class="card-header cinema-card-header py-3">
                    <h2 id="create-film-heading" class="h4 mb-0">Añadir Película</h2>
                </div>
                <div class="card-body p-4">
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('createFilm') }}" method="POST" aria-labelledby="create-film-heading">
                        @csrf

                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Nombre <span class="text-danger" aria-hidden="true">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" enterkeyhint="next" required>
                        </div>

                        <div class="form-group">
                            <label for="year" class="font-weight-bold">Año <span class="text-danger" aria-hidden="true">*</span></label>
                            <input type="number" id="year" name="year" value="{{ old('year') }}" inputmode="numeric" class="form-control" enterkeyhint="next" required>
                        </div>

                        <div class="form-group">
                            <label for="genre" class="font-weight-bold">Género <span class="text-danger" aria-hidden="true">*</span></label>
                            <input type="text" id="genre" name="genre" value="{{ old('genre') }}" class="form-control" enterkeyhint="next" required>
                        </div>

                        <div class="form-group">
                            <label for="country" class="font-weight-bold">País <span class="text-danger" aria-hidden="true">*</span></label>
                            <input type="text" id="country" name="country" value="{{ old('country') }}" class="form-control" enterkeyhint="next" required>
                        </div>

                        <div class="form-group">
                            <label for="duration" class="font-weight-bold">Duración (min) <span class="text-danger" aria-hidden="true">*</span></label>
                            <input type="number" id="duration" name="duration" value="{{ old('duration') }}" inputmode="numeric" class="form-control" enterkeyhint="next" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="img_url" class="font-weight-bold">Imagen URL <span class="text-danger" aria-hidden="true">*</span></label>
                            <input type="text" id="img_url" name="img_url" value="{{ old('img_url') }}" class="form-control" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="done" required>
                        </div>

                        <button type="submit" class="btn btn-cinema btn-block">Enviar</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
