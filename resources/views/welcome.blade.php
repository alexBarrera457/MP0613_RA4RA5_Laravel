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
    <div class="mb-4">
        <h1>Películas</h1>
        <p class="text-muted">Consulta el catálogo o añade una película.</p>
    </div>

    @if (!empty($error))
        <div class="alert alert-danger" role="alert">{{ $error }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">Añadir película</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('film') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input class="form-control" type="text" name="name" id="name" value="{{ old('name') }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="age">Año de estreno</label>
                    <input class="form-control" type="number" name="age" id="age" value="{{ old('age') }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="genre">Género</label>
                    <select class="form-control" name="genre" id="genre" required>
                        <option value="">Selecciona un género</option>
                        <option value="Accion">Acción</option>
                        <option value="Comedia">Comedia</option>
                        <option value="Drama">Drama</option>
                        <option value="Ciencia Ficcion">Ciencia Ficción</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="country">País</label>
                    <input class="form-control" type="text" name="country" id="country" value="{{ old('country') }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="duration">Duración (minutos)</label>
                    <input class="form-control" type="number" name="duration" id="duration" value="{{ old('duration') }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="image">URL de la imagen</label>
                    <input class="form-control" type="url" name="image" id="image" value="{{ old('image') }}"
                        required>
                </div>

                <button class="btn btn-primary" type="submit">Añadir película</button>
            </form>
        </div>
    </div>
@endsection

@section('footer')
    <p>Resultados</p>
@endsection
