@extends('layouts.app')

@section('title', 'Мои бронирования')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/beats.css') }}">
    <style>
        .bookings-page {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .bookings-page__title {
            font-size: 32px;
            text-align: center;
            margin-bottom: 30px;
            color: #363636;
        }
        .booking-card {
            background-color: #363636;
            border: 1px solid black;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: border-color 0.2s ease;
        }
        .booking-card:hover {
            border-color: #DE0000;
        }
        .booking-card__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #555;
        }
        .booking-card__studio {
            color: #DE0000;
            font-size: 20px;
            font-weight: bold;
        }
        .booking-card__status {
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: bold;
        }
        .booking-card__status--pending {
            background-color: #FFA500;
            color: white;
        }
        .booking-card__status--confirmed {
            background-color: green;
            color: white;
        }
        .booking-card__status--cancelled {
            background-color: #666;
            color: white;
        }
        .booking-card__info {
            color: white;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .booking-card__info strong {
            color: #ccc;
        }
        .booking-card__actions {
            margin-top: 15px;
            text-align: right;
        }
        .booking-card__cancel-btn {
            padding: 8px 20px;
            background-color: #DE0000;
            color: white;
            border: 1px solid black;
            border-radius: 15px;
            cursor: pointer;
            font-family: 'IstokWeb-Regular', sans-serif;
            transition: all 0.2s ease;
        }
        .booking-card__cancel-btn:hover {
            background-color: #b80000;
        }
        .bookings-page__empty {
            text-align: center;
            padding: 50px;
            color: #363636;
            font-size: 20px;
        }
        .bookings-page__empty a {
            color: #DE0000;
            text-decoration: underline;
        }
    </style>
@endpush

@section('content')
<div class="bookings-page">
    <h1 class="bookings-page__title">Мои бронирования</h1>

    @if(session('success'))
        <div style="color: green; text-align: center; margin-bottom: 20px; font-size: 18px;">
            {{ session('success') }}
        </div>
    @endif

    @if($bookings->isEmpty())
        <div class="bookings-page__empty">
            <h3>У вас ещё нет бронирований 😔</h3>
            <p style="margin-top: 15px; color: #666;">Забронируйте студию, и она появится здесь.</p>
            <a href="{{ route('studios') }}" style="margin-top: 20px; display: inline-block;">Перейти к списку студий</a>
        </div>
    @else
        @foreach($bookings as $booking)
            <div class="booking-card">
                <div class="booking-card__header">
                    <div class="booking-card__studio">{{ $booking->studio->name }}</div>
                    <div class="booking-card__status booking-card__status--{{ $booking->status }}">
                        @if($booking->status === 'pending') Ожидает
                        @elseif($booking->status === 'confirmed') Подтверждено
                        @elseif($booking->status === 'cancelled') Отменено
                        @endif
                    </div>
                </div>

                <div class="booking-card__info">
                    <strong>Адрес:</strong> {{ $booking->studio->address }}
                </div>
                <div class="booking-card__info">
                    <strong>Дата:</strong> {{ $booking->booking_date->format('d.m.Y') }}
                </div>
                <div class="booking-card__info">
                    <strong>Время:</strong> {{ $booking->booking_time }} ({{ $booking->duration_hours }} ч.)
                </div>
                <div class="booking-card__info">
                    <strong>Телефон:</strong> {{ $booking->contact_phone }}
                </div>
                @if($booking->comment)
                    <div class="booking-card__info">
                        <strong>Комментарий:</strong> {{ $booking->comment }}
                    </div>
                @endif

                @if($booking->status !== 'cancelled')
                    <div class="booking-card__actions">
                        <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="booking-card__cancel-btn" 
                                    onclick="return confirm('Вы уверены, что хотите отменить бронирование?')">
                                Отменить бронирование
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    @endif
</div>
@endsection