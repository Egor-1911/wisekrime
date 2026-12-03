<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    /**
     * Отображение каталога студий (база для Функций 6, 8, 12)
     */
    public function index(Request $request)
    {
        $query = Studio::query();

        // Функция 6: Поиск по названию или адресу
        if ($request->has('search') && !empty($request->search)) {
            $search = mb_strtolower($request->search);
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(address) LIKE ?', ["%{$search}%"]);
            });
        }

        $studios = $query->orderBy('name')->get();
        
        return view('studios', compact('studios'));
    }

    /**
     * Детали студии + форма бронирования (Функция 12)
     */
    public function show($id)
    {
        $studio = Studio::findOrFail($id);
        return view('studio-details', compact('studio'));
    }
}