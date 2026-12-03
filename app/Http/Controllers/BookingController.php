<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Страница деталей студии + форма бронирования (Функция 12)
     */
    public function show($id)
    {
        $studio = Studio::findOrFail($id);
        
        // Получаем занятые слоты этой студии
        $bookedSlots = Booking::where('studio_id', $id)
            ->where('status', '!=', 'cancelled')
            ->pluck('booking_time', 'booking_date')
            ->toArray();

        return view('studio-details', compact('studio', 'bookedSlots'));
    }

    /**
     * Обработка формы бронирования (Функция 12)
     */
    public function store(Request $request)
    {
        $request->validate([
            'studio_id' => 'required|exists:studios,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
            'duration_hours' => 'required|integer|min:1|max:8',
            'contact_phone' => 'required|string|max:20',
            'comment' => 'nullable|string|max:500',
        ], [
            'booking_date.after_or_equal' => 'Дата бронирования должна быть сегодня или позже',
            'booking_time.date_format' => 'Время должно быть в формате ЧЧ:ММ',
            'duration_hours.min' => 'Минимальная длительность — 1 час',
            'duration_hours.max' => 'Максимальная длительность — 8 часов',
        ]);

        // Проверка на конфликт (нельзя бронировать занятое время)
        $conflict = Booking::where('studio_id', $request->studio_id)
            ->where('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($conflict) {
            return back()->withErrors([
                'booking_time' => 'Это время уже занято. Выберите другое время или дату.',
            ])->withInput();
        }

        // Создаём бронирование
        Booking::create([
            'user_id' => Auth::id(),
            'studio_id' => $request->studio_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'duration_hours' => $request->duration_hours,
            'contact_phone' => $request->contact_phone,
            'comment' => $request->comment,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Студия успешно забронирована!');
    }

    /**
     * Список бронирований текущего пользователя
     */
    public function index()
    {
        $bookings = Booking::with('studio')
            ->where('user_id', Auth::id())
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc')
            ->get();

        return view('bookings', compact('bookings'));
    }

    /**
     * Отмена бронирования
     */
    public function cancel($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Бронирование отменено.');
    }
}