@extends('layouts.app')

@section('title', 'Bikes')  

@section('content')
    <div class="carrousel">
        <img src="{{ asset('./images/carrousel/Aventura_ciclista_1.png') }}" alt="Imagen de carrousel para presentar la pagina" class="carrousel__image">
    </div>

    <section class="bike-section" >
        <h2 class="bike-section__title" >Catálogo</h2>

        <div class="bike-section__controls">
            <select name="filter-model" id="filter-model" class="bike-section__select">
                <option value="all">Todos los modelos</option>
                @foreach($bikes->pluck('model')->unique() as $model)
                    <option value="{{ strtolower($model) }}">{{ __($model) }}</option>
                @endforeach
             </select>
            <select name="sort-price" id="sort-price" class="bike-section__select">
                <option value="default">Orden por defecto</option>
                <option value="asc">Precio: menor a mayor</option>
                <option value="desc">Precio: mayor a menor</option>
            </select>
            <label class="bike-section__checkbox">
                <input type="checkbox" id="filter-available">
                Solo disponibles
            </label>
        </div>

        @if(session('error'))
            <x-error-message>
                {{ session('error') }}
            </x-error-message>
        @endif

        <p id="catalog-status" class="sr-only" aria-live="polite"></p>

        <p id="no-results" class="bike-section__empty bike-section__empty--hidden">
            Ninguna bicicleta encontrada
        </p>

        <div id="bike-grid" class="bike-grid">
            @forelse($bikes as $bike)

            <x-bikes.card data-model="{{ strtolower($bike->model) }}" data-price="{{ $bike->price_per_hour }}" data-status="{{ $bike->status }}">
                <img src="{{ asset('images/bikes/bike1.jpeg') }}" alt="Imagen de la bicicleta {{ $bike->serial_number }}" class="bike-card__image">
                <div class="bike-card__content">
                    <h3 class="bike-card__title">{{ $bike->serial_number }}</h3>
                    <p class="bike-card__model">{{ __($bike->model) }}</p>
                    <span class="bike-card__status {{ in_array($bike->status, ['retired', 'maintenance']) ? 'bg-danger' : '' }}">{{ $bike->status }}</span>
                    <p class="bike-card__price"> {{__('Precio')}} {{ $bike->price_per_hour }} €</p>
                    <a href="{{ route('bikes.show', $bike) }}" class="bike-card__button" arial-label="Detalles de {{ $bike->serial_number }}">Detalles</a>
                </div>
            </x-bikes.card>

            @empty
                <h3>No hay bicicletas</h3>

            @endforelse            
        </div>

    </section>
@endsection
