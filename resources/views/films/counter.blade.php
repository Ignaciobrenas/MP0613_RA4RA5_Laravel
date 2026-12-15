@extends('layouts.master')

@section('title', $title)

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <section class="card cinema-card text-center" aria-labelledby="counter-heading">
                <div class="card-header cinema-card-header py-3">
                    <h1 id="counter-heading" class="h4 mb-0">{{ $title }}</h1>
                </div>
                <div class="card-body p-5">
                    @if(empty($totalFilms))
                        <div class="alert alert-danger mb-4" role="alert">
                            No se ha encontrado ninguna película
                        </div>
                    @else
                        <p class="counter-number mb-2">{{ $totalFilms }}</p>
                        <p class="lead text-muted mb-4">Total de películas: {{ $totalFilms }}</p>
                    @endif

                    <div class="d-flex flex-wrap justify-content-center">
                        <a href="/filmout/sortFilms" class="btn btn-cinema mr-2 mb-2">Ver listado</a>
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary mb-2">Volver al inicio</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
