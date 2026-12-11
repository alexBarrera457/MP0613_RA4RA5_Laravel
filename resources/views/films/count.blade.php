@extends('layouts.master')

@section('header')
    <nav class="navbar navbar-expand navbar-dark bg-dark rounded shadow-sm">
        <a class="navbar-brand" href="{{ route('listFilms') }}">Cine</a>
        <div class="navbar-nav flex-row flex-wrap">
            <a class="nav-item nav-link" href="{{ route('oldFilms') }}">Pelis antiguas</a>
            <a class="nav-item nav-link" href="{{ route('newFilms') }}">Pelis nuevas</a>
            <a class="nav-item nav-link" href="{{ route('listFilms') }}">Todas</a>
            <a class="nav-item nav-link" href="/">Añadir película</a>
            <a class="nav-item nav-link" href="{{ route('listFilmsByYear') }}">Por año</a>
            <a class="nav-item nav-link" href="{{ route('listFilmsByGenre') }}">Por género</a>
            <a class="nav-item nav-link" href="{{ route('listSortFilmsYear') }}">Ordenar</a>
            <a class="nav-item nav-link" href="{{ route('countFilm') }}">Contador</a>
        </div>
    </nav>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <h1 class="h3">{{ $title }}</h1>
            @if (empty($counter))
                <p class="alert alert-warning mb-0">No se ha encontrado ninguna película.</p>
            @else
                <p class="display-4 text-primary mb-0">{{ $counter }}</p>
                <p class="text-muted mb-0">películas en el catálogo</p>
            @endif
        </div>
    </div>
@endsection

@section('footer')
    <p class="mb-0">Movies List</p>
@endsection
