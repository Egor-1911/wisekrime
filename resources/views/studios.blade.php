@extends('layouts.app')

@section('title', 'Студии')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/studios.css') }}">
@endpush

@section('content')
<div class="studios">
    <h1 class="studios__title">Студии</h1>

    <div class="studios__container">
        <!-- Поиск -->
        <form action="{{ route('studios') }}" method="GET" class="studios__search">
            <img class="studios__search-icon" src="{{ asset('img/Search.png') }}" alt="search">
            <input class="studios__search-input" type="search" name="search"
                   placeholder="Какую студию вы хотите найти?"
                   value="{{ request('search') }}">

                   @if(request('search'))
                        <div style="text-align: center; margin-bottom: 20px;">
                            <a href="{{ route('studios') }}" class="studios__search-reset">Сбросить поиск</a>
                        </div>
                    @endif
                    
            <button type="submit" class="studios__search-btn">Найти</button>
            
        </form>

        

        <!-- Список + Карта -->
        <div class="studios__content">
            <div class="studios__list">
                @forelse($studios as $studio)
                    <div class="studios__item">
                        <h3>{{ $studio->name }}</h3>
                        <p>{{ $studio->address }}</p>
                        <h4>{{ $studio->work_hours }}</h4>
                        <a href="{{ route('studios.show', $studio->id) }}" class="studios__item-btn">Подробнее</a>
                    </div>
                @empty
                    <div class="studios__empty">
                        <h3>Студии не найдены 😔</h3>
                        <a href="{{ route('studios') }}">Показать все</a>
                    </div>
                @endforelse
            </div>

            <div class="studios__map">
                <img src="{{ asset('img/map.png') }}" alt="map">
            </div>
        </div>
    </div>
</div>
@endsection