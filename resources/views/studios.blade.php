@extends('layouts.app')

@section('title', 'Студии')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/studios.css') }}">
@endpush

@section('content')
<div class="studios">
    <h1 class="studios__title">Студии</h1>

    <div class="studios__container">
        <!-- Поиск (Функция 6) -->
        <form action="{{ route('studios') }}" method="GET" class="studios__search">
            <img class="studios__search-icon" src="{{ asset('img/Search.png') }}" alt="search">
            <input class="studios__search-input" type="search" name="search"
                   placeholder="Какую студию вы хотите найти?"
                   value="{{ request('search') }}">
                   @if(request('search'))
                        <a href="{{ route('studios') }}" class="studios__search-reset">Сбросить поиск</a>
                    @endif
            <button type="submit" class="studios__search-btn">Найти</button>
        </form>

        

        <!-- Список + Карта -->
        <div class="studios__content">
            <div class="studios__list">
                @forelse($studios as $studio)
                    <div class="studios__item" data-lat="{{ $studio->lat }}" data-lng="{{ $studio->lng }}" data-id="{{ $studio->id }}">
                        <h3>{{ $studio->name }}</h3>
                        <p>{{ $studio->address }}</p>
                        <h4>{{ $studio->work_hours }}</h4>
                        <a href="{{ route('studios.show', $studio->id) }}" class="studios__item-btn">Подробнее</a>
                    </div>
                @empty
                    <div class="studios__empty">
                        <h3>Студии не найдены</h3>
                        <a href="{{ route('studios') }}">Показать все</a>
                    </div>
                @endforelse
            </div>

            <!-- Функция 8: Интерактивная Яндекс.Карта -->
            <div class="studios__map" id="map"></div>
        </div>
    </div>
</div>
@endsection



@push('scripts')
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>

@php
    // Готовим данные для карты прямо в шаблоне
    $studiosForMap = $studios->map(fn($s) => [
        'id' => $s->id,
        'name' => $s->name,
        'address' => $s->address,
        'lat' => (float) $s->lat,
        'lng' => (float) $s->lng,
        'phone' => $s->phone,
    ])->values();
@endphp

<script>
    const studios = @json($studiosForMap);

    ymaps.ready(init);

    function init() {
        const map = new ymaps.Map("map", {
            center: [56.4847, 84.9483],
            zoom: 13,
            controls: ['zoomControl', 'searchControl']
        });

        studios.forEach(studio => {
            const placemark = new ymaps.Placemark(
                [studio.lat, studio.lng],
                {
                    balloonContentHeader: studio.name,
                    balloonContentBody: `
                        <p><strong>Адрес:</strong> ${studio.address}</p>
                        <p><strong>Телефон:</strong> ${studio.phone || 'Не указан'}</p>
                        <a href="/studios/${studio.id}" style="color: #DE0000; font-weight: bold;">Подробнее →</a>
                    `,
                    hintContent: studio.name
                },
                {
                    preset: 'islands#redDotIcon'
                }
            );
            map.geoObjects.add(placemark);
        });

        // Клик по карточке студии → центрируем карту
        document.querySelectorAll('.studios__item').forEach(item => {
            item.addEventListener('click', function() {
                const lat = parseFloat(this.dataset.lat);
                const lng = parseFloat(this.dataset.lng);
                
                map.setCenter([lat, lng], 16, { duration: 500 });
                
                map.geoObjects.each(function(obj) {
                    if (obj.geometry.getCoordinates()[0] === lat && 
                        obj.geometry.getCoordinates()[1] === lng) {
                        obj.balloon.open();
                    }
                });
            });
        });
    }
</script>
@endpush