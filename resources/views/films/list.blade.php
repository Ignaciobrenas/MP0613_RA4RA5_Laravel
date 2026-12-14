@extends('layouts.master')

@section('title', $title)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h1 id="films-heading" class="h2 mb-2 mb-sm-0">{{ $title }}</h1>
        <a href="{{ url('/') }}" class="btn btn-cinema">Volver al inicio</a>
    </div>

    @if(empty($films))
        <div class="alert alert-danger shadow-sm" role="alert">
            No se ha encontrado ninguna película
        </div>
    @else
        <div tabindex="0" role="region" aria-labelledby="films-heading" class="table-responsive films-table-wrapper bg-white rounded shadow-sm">
            <table class="table table-hover table-striped mb-0 films-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Año</th>
                        <th scope="col">Género</th>
                        <th scope="col">País</th>
                        <th scope="col">Duración</th>
                        <th scope="col">Imagen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($films as $film)
                        <tr>
                            <th scope="row">{{ $film['name'] }}</th>
                            <td data-label="Año">
                                <span class="badge badge-dark px-2 py-1">{{ $film['year'] }}</span>
                            </td>
                            <td data-label="Género">
                                <span class="badge badge-warning px-2 py-1">{{ $film['genre'] }}</span>
                            </td>
                            <td data-label="País">{{ $film['country'] }}</td>
                            <td data-label="Duración">{{ $film['duration'] }} min</td>
                            <td data-label="Imagen">
                                <img
                                    src="{{ $film['img_url'] }}"
                                    alt="Póster de {{ $film['name'] }}"
                                    width="100"
                                    height="120"
                                    loading="lazy"
                                    class="film-poster rounded shadow-sm"
                                >
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
