@extends('layouts.app')

@section('title', 'Админ-панель')

@push('styles')
<style>
    .admin-page { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
    .admin-page__header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 30px; flex-wrap: wrap; gap: 15px;
    }
    .admin-page__title { font-size: 32px; color: #363636; }
    .admin-page__subtitle {
        font-size: 16px; color: #666; margin-top: 5px;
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

    /* Карточки статистики */
    .admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px; margin-bottom: 40px;
    }
    .admin-stats__card {
        background-color: #363636; border: 1px solid black;
        border-radius: 15px; padding: 25px; text-align: center;
        transition: all 0.2s ease;
    }
    .admin-stats__card:hover {
        border-color: #DE0000; transform: translateY(-2px);
    }
    .admin-stats__icon {
        font-size: 32px; margin-bottom: 10px;
    }
    .admin-stats__value {
        font-size: 36px; font-weight: bold;
        color: #DE0000; margin-bottom: 5px;
    }
    .admin-stats__label {
        color: white; font-size: 14px;
    }

    /* Секции */
    .admin-section {
        background-color: #363636; border: 1px solid black;
        border-radius: 15px; padding: 25px; margin-bottom: 30px;
    }
    .admin-section__header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 20px; padding-bottom: 15px;
        border-bottom: 1px solid #555;
    }
    .admin-section__title {
        font-size: 22px; color: white;
    }
    .admin-section__link {
        color: #DE0000; text-decoration: none;
        font-size: 14px; transition: color 0.2s ease;
    }
    .admin-section__link:hover { color: #b80000; }

    /* Таблица последних заказов */
    .admin-mini-table {
        width: 100%;
    }
    .admin-mini-table__row {
        display: grid;
        grid-template-columns: 80px 1fr 150px 120px;
        padding: 12px 0;
        border-bottom: 1px solid #444;
        color: white; align-items: center;
    }
    .admin-mini-table__row:last-child { border-bottom: none; }
    .admin-mini-table__row:hover { background-color: #454545; margin: 0 -25px; padding-left: 25px; padding-right: 25px; }
    .admin-mini-table__id {
        color: #DE0000; font-weight: bold;
    }
    .admin-mini-table__empty {
        text-align: center; color: #aaa;
        padding: 20px;
    }

    /* Быстрые действия */
    .admin-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }
    .admin-actions__btn {
        display: flex; align-items: center; justify-content: center;
        gap: 10px; padding: 15px 20px;
        background-color: #DE0000; color: white;
        border-radius: 15px; text-decoration: none;
        border: 1px solid black; font-size: 16px;
        font-family: 'IstokWeb-Regular', sans-serif;
        transition: all 0.2s ease; text-align: center;
    }
    .admin-actions__btn:hover {
        background-color: #b80000; border-color: #b80000;
    }
    .admin-actions__btn--secondary {
        background-color: #454545;
    }
    .admin-actions__btn--secondary:hover {
        background-color: #555;
    }

    @media (max-width: 900px) {
        .admin-mini-table__row {
            grid-template-columns: 80px 1fr 120px;
        }
        .admin-mini-table__row > :nth-child(4) {
            display: none;
        }
    }

    @media (max-width: 600px) {
        .admin-stats {
            grid-template-columns: repeat(2, 1fr);
        }
        .admin-stats__value { font-size: 28px; }
        .admin-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-page">
    <div class="admin-page__header">
        <div>
            <h1 class="admin-page__title">Админ-панель WiseKrime</h1>
            <p class="admin-page__subtitle">Добро пожаловать, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    <div class="admin-page__nav">
        <a href="{{ route('admin.dashboard') }}" class="admin-page__nav-link active">Обзор</a>
        <a href="{{ route('admin.beats') }}" class="admin-page__nav-link">Биты</a>
        <a href="{{ route('admin.studios') }}" class="admin-page__nav-link">Студии</a>
    </div>

    @if(session('success'))
        <div style="background: #2d5a2d; color: white; padding: 15px; border-radius: 15px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #5a2d2d; color: white; padding: 15px; border-radius: 15px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Статистика -->
    <div class="admin-stats">
        <div class="admin-stats__card">
            <div class="admin-stats__icon"></div>
            <div class="admin-stats__value">{{ $stats['users'] }}</div>
            <div class="admin-stats__label">Пользователей</div>
        </div>
        <div class="admin-stats__card">
            <div class="admin-stats__icon"></div>
            <div class="admin-stats__value">{{ $stats['beats'] }}</div>
            <div class="admin-stats__label">Битов</div>
        </div>
        <div class="admin-stats__card">
            <div class="admin-stats__icon"></div>
            <div class="admin-stats__value">{{ $stats['orders'] }}</div>
            <div class="admin-stats__label">Заказов</div>
        </div>
        <div class="admin-stats__card">
            <div class="admin-stats__icon"></div>
            <div class="admin-stats__value">{{ $stats['studios'] }}</div>
            <div class="admin-stats__label">Студий</div>
        </div>
        <div class="admin-stats__card">
            <div class="admin-stats__icon"></div>
            <div class="admin-stats__value">{{ number_format($stats['revenue'], 0, ',', ' ') }} ₽</div>
            <div class="admin-stats__label">Выручка</div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="admin-section">
        <div class="admin-section__header">
            <h2 class="admin-section__title">Быстрые действия</h2>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.beats.create') }}" class="admin-actions__btn">
                Добавить бит
            </a>
            <a href="{{ route('admin.studios.create') }}" class="admin-actions__btn">
                Добавить студию
            </a>
            <a href="{{ route('admin.orders') }}" class="admin-actions__btn admin-actions__btn--secondary">
                Все заказы
            </a>
            <a href="{{ route('admin.users') }}" class="admin-actions__btn admin-actions__btn--secondary">
                Все пользователи
            </a>
        </div>
    </div>

    <!-- Последние заказы -->
    <div class="admin-section">
        <div class="admin-section__header">
            <h2 class="admin-section__title">Последние заказы</h2>
            <a href="{{ route('admin.orders') }}" class="admin-section__link">Все заказы →</a>
        </div>

        @if($latestOrders->isNotEmpty())
            <div class="admin-mini-table">
                <div class="admin-mini-table__row" style="font-weight: bold; color: #aaa; font-size: 14px;">
                    <div>№</div>
                    <div>Пользователь</div>
                    <div>Сумма</div>
                    <div>Дата</div>
                </div>
                @foreach($latestOrders as $order)
                    <div class="admin-mini-table__row">
                        <div class="admin-mini-table__id">#{{ $order->id }}</div>
                        <div>{{ $order->user->name ?? 'Неизвестно' }}</div>
                        <div>{{ number_format($order->total_price, 0, ',', ' ') }} ₽</div>
                        <div>{{ $order->created_at->format('d.m.Y H:i') }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="admin-mini-table__empty">Заказов пока нет</div>
        @endif
    </div>

    <!-- Последние пользователи -->
    <div class="admin-section">
        <div class="admin-section__header">
            <h2 class="admin-section__title">Последние регистрации</h2>
            <a href="{{ route('admin.users') }}" class="admin-section__link">Все пользователи →</a>
        </div>

        @if($latestUsers->isNotEmpty())
            <div class="admin-mini-table">
                <div class="admin-mini-table__row" style="font-weight: bold; color: #aaa; font-size: 14px;">
                    <div>ID</div>
                    <div>Имя</div>
                    <div>Email</div>
                    <div>Дата</div>
                </div>
                @foreach($latestUsers as $user)
                    <div class="admin-mini-table__row">
                        <div class="admin-mini-table__id">{{ $user->id }}</div>
                        <div>{{ $user->name }} {{ $user->surname }}</div>
                        <div>{{ $user->email }}</div>
                        <div>{{ $user->created_at->format('d.m.Y') }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="admin-mini-table__empty">Пользователей пока нет</div>
        @endif
    </div>
</div>
@endsection