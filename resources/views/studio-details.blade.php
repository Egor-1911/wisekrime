@extends('layouts.app')

@section('title', $studio->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/studios.css') }}">
    <style>
        .studio-details {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .studio-details__title {
            font-size: 32px;
            color: #363636;
            margin-bottom: 20px;
        }
        .studio-details__card {
            background-color: #363636;
            border: 1px solid black;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .studio-details__info {
            color: white;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .studio-details__info strong {
            color: #DE0000;
        }
        .studio-details__description {
            color: #ccc;
            font-size: 16px;
            line-height: 1.6;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #555;
        }
        .booking-form__title {
            font-size: 24px;
            color: #363636;
            margin-bottom: 20px;
        }
        .booking-form {
            background-color: #363636;
            border: 1px solid black;
            border-radius: 15px;
            padding: 30px;
        }
        .booking-form__group {
            margin-bottom: 20px;
        }
        .booking-form__label {
            display: block;
            color: white;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .booking-form__input {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border: 1px solid black;
            border-radius: 15px;
            background-color: #454545;
            color: white;
            font-size: 16px;
            font-family: 'IstokWeb-Regular', sans-serif;
            outline: none;
            transition: border-color 0.2s ease;
        }
        .booking-form__input:focus {
            border-color: #DE0000;
        }
        .booking-form__input::placeholder {
            color: #aaa;
        }
        .booking-form__error {
            color: #DE0000;
            font-size: 14px;
            margin-top: 5px;
        }
        .booking-form__submit {
            width: 100%;
            height: 50px;
            background-color: #DE0000;
            color: white;
            border: 1px solid black;
            border-radius: 15px;
            font-size: 18px;
            font-family: 'IstokWeb-Regular', sans-serif;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 10px;
        }
        .booking-form__submit:hover {
            background-color: #b80000;
            border-color: #b80000;
        }
        .booking-form__back {
            display: inline-block;
            margin-top: 20px;
            color: #DE0000;
            text-decoration: underline;
            font-size: 16px;
        }
    </style>
@endpush

@section('content')
<div class="studio-details">
    <h1 class="studio-details__title">{{ $studio->name }}</h1>

    <div class="studio-details__card">
        <div class="studio-details__info">
            <strong>Адрес:</strong> {{ $studio->address }}
        </div>
        <div class="studio-details__info">
            <strong>Телефон:</strong> {{ $studio->phone ?? 'Не указан' }}
        </div>
        <div class="studio-details__info">
            <strong>Часы работы:</strong> {{ $studio->work_hours ?? 'Не указаны' }}
        </div>
        @if($studio->description)
            <div class="studio-details__description">
                {{ $studio->description }}
            </div>
        @endif
    </div>

    @auth
        <h2 class="booking-form__title">Забронировать студию</h2>

        <form class="booking-form" action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <input type="hidden" name="studio_id" value="{{ $studio->id }}">

            <div class="booking-form__group">
                <label class="booking-form__label">Дата бронирования *</label>
                <input type="date" name="booking_date" class="booking-form__input" 
                       value="{{ old('booking_date') }}" min="{{ date('Y-m-d') }}" required>
                @error('booking_date')
                    <div class="booking-form__error">{{ $message }}</div>
                @enderror
            </div>

            <div class="booking-form__group">
                <label class="booking-form__label">Время начала *</label>
                <input type="time" name="booking_time" class="booking-form__input" 
                       value="{{ old('booking_time') }}" required>
                @error('booking_time')
                    <div class="booking-form__error">{{ $message }}</div>
                @enderror
            </div>

            <div class="booking-form__group">
                <label class="booking-form__label">Длительность (часов) *</label>
                <input type="number" name="duration_hours" class="booking-form__input" 
                       value="{{ old('duration_hours', 2) }}" min="1" max="8" required>
                @error('duration_hours')
                    <div class="booking-form__error">{{ $message }}</div>
                @enderror
            </div>

            <div class="booking-form__group">
                <label class="booking-form__label">Контактный телефон *</label>
                <input type="tel" name="contact_phone" class="booking-form__input" 
                       placeholder="+7 (___) ___-__-__" 
                       value="{{ old('contact_phone', Auth::user()->phone ?? '') }}" required>
                @error('contact_phone')
                    <div class="booking-form__error">{{ $message }}</div>
                @enderror
            </div>

            <div class="booking-form__group">
                <label class="booking-form__label">Комментарий (необязательно)</label>
                <textarea name="comment" class="booking-form__input" 
                          style="height: 100px; padding: 15px; resize: vertical;" 
                          placeholder="Опишите цель бронирования...">{{ old('comment') }}</textarea>
                @error('comment')
                    <div class="booking-form__error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="booking-form__submit">Забронировать</button>
        </form>
    @else
        <div class="booking-form">
            <p style="color: white; text-align: center; font-size: 18px;">
                Для бронирования студии необходимо 
                <a href="{{ route('login') }}" style="color: #DE0000;">войти</a> или 
                <a href="{{ route('register') }}" style="color: #DE0000;">зарегистрироваться</a>.
            </p>
        </div>
    @endauth

    <a href="{{ route('studios') }}" class="booking-form__back">← Вернуться к списку студий</a>
</div>
@endsection