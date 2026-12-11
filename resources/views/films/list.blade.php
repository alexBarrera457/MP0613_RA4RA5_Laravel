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
<h1 class="mb-4">{{ $title }}</h1>

@if (empty($films))
    <div class="alert alert-warning" role="alert">No se ha encontrado ninguna película.</div>
@else
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr>
                            @foreach ($films as $film)
                                @foreach (array_keys($film) as $key)
                                    <th>{{ $key }}</th>
                                @endforeach
                            @break
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($films as $film)
                        <tr>
                            <td>{{ $film['name'] }}</td>
                            <td>{{ $film['year'] }}</td>
                            <td>{{ $film['genre'] }}</td>
                            <td>{{ $film['country'] }}</td>
                            <td>{{ $film['duration'] }}</td>
                            <td><img src="{{ $film['img_url'] }}" alt="Imagen de {{ $film['name'] }}"
                                class="img-thumbnail" style="width: 100px; height: 120px; object-fit: cover;"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>
@endif
@endsection

@section('footer')
    <p class="mb-0">Movies List</p>
@endsection
