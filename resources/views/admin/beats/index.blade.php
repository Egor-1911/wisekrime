@extends('layouts.app')

@section('title', 'Управление битами')

@push('styles')
<style>
    .admin-page { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
    .admin-page__header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 30px; flex-wrap: wrap; gap: 15px;
    }
    .admin-page__title { font-size: 32px; color: #363636; }
    .admin-page__btn {
        display: inline-block; padding: 12px 24px;
        background-color: #DE0000; color: white;
        border-radius: 15px; text-decoration: none;
        border: 1px solid black; font-size: 16px;
        font-family: 'IstokWeb-Regular', sans-serif;
        transition: all 0.2s ease;
    }
    .admin-page__btn:hover { background-color: #b80000; }
    .admin-page__btn--danger {
        background-color: #363636; color: #DE0000;
        border-color: #DE0000;
    }
    .admin-page__btn--danger:hover {
        background-color: #DE0000; color: white;
    }
    .admin-page__btn--small {
        padding: 8px 16px; font-size: 14px;
    }
    .admin-page__nav {
        display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap;
    }
    .admin-page__nav-link {
        padding: 10px 20px; background-color: #363636;
        color: white; border-radius: 15px; text-decoration: none;
        border: 1px solid black; font-size: 14px;
        transition: all 0.2s ease;
    }
    .admin-page__nav-link:hover,
    .admin-page__nav-link.active {
        background-color: #DE0000; border-color: #DE0000;
    }

    .admin-table {
        width: 100%; background-color: #363636;
        border-radius: 15px; border: 1px solid black;
        overflow: hidden;
    }
    .admin-table__header {
        display: grid;
        grid-template-columns: 80px 2fr 100px 80px 120px 200px;
        padding: 15px 20px; background-color: #2a2a2a;
        color: white; font-weight: bold; font-size: 14px;
        border-bottom: 1px solid black;
    }
    .admin-table__row {
        display: grid;
        grid-template-columns: 80px 2fr 100px 80px 120px 200px;
        padding: 15px 20px; color: white;
        border-bottom: 1px solid #444;
        align-items: center;
    }
    .admin-table__row:last-child { border-bottom: none; }
    .admin-table__row:hover { background-color: #454545; }
    .admin-table__cover {
        width: 60px; height: 60px; border-radius: 10px;
        object-fit: cover; border: 1px solid black;
    }
    .admin-table__actions {
        display: flex; gap: 8px; flex-wrap: wrap;
    }
    .admin-table__empty {
        padding: 40px; text-align: center;
        color: white; font-size: 18px;
    }

    @media (max-width: 900px) {
        .admin-table__header,
        .admin-table__row {
            grid-template-columns: 60px 1fr 80px 140px;
            gap: 10px;
        }
        .admin-table__header > :nth-child(4),
        .admin-table__header > :nth-child(5),
        .admin-table__row > :nth-child(4),
        .admin-table__row > :nth-child(5) {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-page">
    <div class="admin-page__header">
        <h1 class="admin-page__title">Управление битами</h1>
        <a href="{{ route('admin.beats.create') }}" class="admin-page__btn">+ Добавить бит</a>
    </div>

    <div class="admin-page__nav">
        <a href="{{ route('admin.dashboard') }}" class="admin-page__nav-link">Обзор</a>
        <a href="{{ route('admin.beats') }}" class="admin-page__nav-link active">Биты</a>
        <a href="{{ route('admin.studios') }}" class="admin-page__nav-link">Студии</a>
    </div>

    @if(session('success'))
        <div style="background: #2d5a2d; color: white; padding: 15px; border-radius: 15px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-table">
        <div class="admin-table__header">
            <div>Обложка</div>
            <div>Название</div>
            <div>Длительность</div>
            <div>BPM</div>
            <div>Цена</div>
            <div>Действия</div>
        </div>

        @forelse($beats as $beat)
            <div class="admin-table__row">
                <div>
                    <img src="{{ asset('img/' . $beat->cover_image) }}" alt="{{ $beat->title }}" class="admin-table__cover">
                </div>
                <div>
                    <strong>{{ $beat->title }}</strong><br>
                    <small style="color: #aaa;">{{ $beat->tags->pluck('name')->join(', ') }}</small>
                </div>
                <div>{{ $beat->duration }}</div>
                <div>{{ $beat->bpm }}</div>
                <div>{{ number_format($beat->price, 0, ',', ' ') }} ₽</div>
                <div class="admin-table__actions">
                    <a href="{{ route('admin.beats.edit', $beat->id) }}" class="admin-page__btn admin-page__btn--small">Редактировать</a>
                    <form action="{{ route('admin.beats.delete', $beat->id) }}" method="POST" style="display: inline;"
                          onsubmit="return confirm('Удалить бит «{{ $beat->title }}»?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="admin-page__btn admin-page__btn--small admin-page__btn--danger">Удалить</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="admin-table__empty">Биты не добавлены</div>
        @endforelse
    </div>
</div>
@endsection