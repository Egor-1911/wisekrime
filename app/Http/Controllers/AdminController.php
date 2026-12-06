<?php

namespace App\Http\Controllers;

use App\Models\Beat;
use App\Models\Studio;
use App\Models\User;
use App\Models\Order;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /* ==================== ДАШБОРД ==================== */

    public function dashboard()
    {
        $stats = [
            'users'   => User::count(),
            'beats'   => Beat::count(),
            'orders'  => Order::count(),
            'studios' => Studio::count(),
            'revenue' => Order::sum('total_price'),
        ];

        // Последние 5 заказов
        $latestOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Последние 5 пользователей
        $latestUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestOrders', 'latestUsers'));
    }

    /* ==================== ПОЛЬЗОВАТЕЛИ ==================== */

    public function users()
    {
        $users = User::with('role')->orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    /* ==================== ЗАКАЗЫ ==================== */

    public function orders()
    {
        $orders = Order::with(['user', 'license'])->orderBy('created_at', 'desc')->get();
        return view('admin.orders', compact('orders'));
    }

    /* ==================== УПРАВЛЕНИЕ ТОВАРАМИ (БИТАМИ) ==================== */

    /**
     * Список битов (Use Case: Управление товарами)
     */
    public function beats()
    {
        $beats = Beat::with('tags')->orderBy('created_at', 'desc')->get();
        return view('admin.beats.index', compact('beats'));
    }

    /**
     * Форма создания бита (Use Case: Заполнение информации о товаре — include)
     */
    public function createBeat()
    {
        return view('admin.beats.create');
    }

    /**
     * Сохранение нового бита
     */
    public function storeBeat(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:200',
            'duration' => 'required|string|max:20',
            'bpm'      => 'required|integer|min:50|max:300',
            'price'    => 'required|numeric|min:0',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags'     => 'required|string|min:1',
        ], [
            'title.required'    => 'Название обязательно',
            'bpm.required'      => 'Укажите BPM',
            'bpm.integer'       => 'BPM должен быть целым числом',
            'bpm.min'           => 'BPM не может быть меньше 50',
            'bpm.max'           => 'BPM не может быть больше 300',
            'price.required'    => 'Укажите цену',
            'price.numeric'     => 'Цена должна быть числом',
            'cover_image.required' => 'Загрузите обложку',
            'cover_image.image'    => 'Файл должен быть изображением',
            'cover_image.max'      => 'Размер файла не более 2 МБ',
            'tags.required'     => 'Укажите хотя бы один тег',
        ]);

        // Сохраняем обложку
        $coverPath = $request->file('cover_image')->store('covers', 'public');

        // Создаём бит
        $beat = Beat::create([
            'title'       => $request->title,
            'duration'    => $request->duration,
            'bpm'         => $request->bpm,
            'price'       => $request->price,
            'cover_image' => basename($coverPath),
        ]);

        // Создаём теги (через запятую)
        $tagNames = array_map('trim', explode(',', $request->tags));
        foreach ($tagNames as $tagName) {
            if (!empty($tagName)) {
                Tag::create([
                    'beat_id' => $beat->id,
                    'name'    => $tagName,
                ]);
            }
        }

        return redirect()->route('admin.beats')
            ->with('success', 'Бит успешно добавлен!');
    }

    /**
     * Форма редактирования бита
     */
    public function editBeat($id)
    {
        $beat = Beat::with('tags')->findOrFail($id);
        return view('admin.beats.edit', compact('beat'));
    }

    /**
     * Обновление бита
     */
    public function updateBeat(Request $request, $id)
    {
        $beat = Beat::findOrFail($id);

        $request->validate([
            'title'    => 'required|string|max:200',
            'duration' => 'required|string|max:20',
            'bpm'      => 'required|integer|min:50|max:300',
            'price'    => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags'     => 'required|string|min:1',
        ]);

        // Если загружена новая обложка — удаляем старую
        if ($request->hasFile('cover_image')) {
            if ($beat->cover_image) {
                Storage::disk('public')->delete('covers/' . $beat->cover_image);
            }
            $coverPath = $request->file('cover_image')->store('covers', 'public');
            $beat->cover_image = basename($coverPath);
        }

        $beat->title    = $request->title;
        $beat->duration = $request->duration;
        $beat->bpm      = $request->bpm;
        $beat->price    = $request->price;
        $beat->save();

        // Обновляем теги: удаляем старые, создаём новые
        Tag::where('beat_id', $beat->id)->delete();
        $tagNames = array_map('trim', explode(',', $request->tags));
        foreach ($tagNames as $tagName) {
            if (!empty($tagName)) {
                Tag::create([
                    'beat_id' => $beat->id,
                    'name'    => $tagName,
                ]);
            }
        }

        return redirect()->route('admin.beats')
            ->with('success', 'Бит успешно обновлён!');
    }

    /**
     * Удаление бита (Use Case: Удаление товара — extend)
     */
    public function deleteBeat($id)
    {
        $beat = Beat::findOrFail($id);

        // Удаляем обложку
        if ($beat->cover_image) {
            Storage::disk('public')->delete('covers/' . $beat->cover_image);
        }

        // Удаляем теги
        Tag::where('beat_id', $beat->id)->delete();

        // Удаляем бит
        $beat->delete();

        return redirect()->route('admin.beats')
            ->with('success', 'Бит удалён!');
    }

    /* ==================== УПРАВЛЕНИЕ СТУДИЯМИ ==================== */

    /**
     * Список студий (Use Case: Управление студиями)
     */
    public function studios()
    {
        $studios = Studio::orderBy('name')->get();
        return view('admin.studios.index', compact('studios'));
    }

    /**
     * Форма создания студии (Use Case: Заполнение информации о студии — include)
     */
    public function createStudio()
    {
        return view('admin.studios.create');
    }

    /**
     * Сохранение новой студии
     */
    public function storeStudio(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'address'     => 'required|string|max:200',
            'phone'       => 'nullable|string|max:20',
            'work_hours'  => 'required|string|max:100',
            'lat'         => 'required|numeric|between:-90,90',
            'lng'         => 'required|numeric|between:-180,180',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required'       => 'Название студии обязательно',
            'address.required'    => 'Адрес обязателен',
            'work_hours.required' => 'Укажите график работы',
            'lat.required'        => 'Укажите широту',
            'lat.between'         => 'Широта должна быть от -90 до 90',
            'lng.required'        => 'Укажите долготу',
            'lng.between'         => 'Долгота должна быть от -180 до 180',
            'image.image'         => 'Файл должен быть изображением',
            'image.max'           => 'Размер файла не более 2 МБ',
        ]);

        $data = $request->only([
            'name', 'address', 'phone', 'work_hours',
            'lat', 'lng', 'description'
        ]);
        $data['availability'] = true;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('studios', 'public');
            $data['image'] = basename($imagePath);
        }

        Studio::create($data);

        return redirect()->route('admin.studios')
            ->with('success', 'Студия успешно добавлена!');
    }

    /**
     * Форма редактирования студии
     */
    public function editStudio($id)
    {
        $studio = Studio::findOrFail($id);
        return view('admin.studios.edit', compact('studio'));
    }

    /**
     * Обновление студии
     */
    public function updateStudio(Request $request, $id)
    {
        $studio = Studio::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:100',
            'address'     => 'required|string|max:200',
            'phone'       => 'nullable|string|max:20',
            'work_hours'  => 'required|string|max:100',
            'lat'         => 'required|numeric|between:-90,90',
            'lng'         => 'required|numeric|between:-180,180',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only([
            'name', 'address', 'phone', 'work_hours',
            'lat', 'lng', 'description'
        ]);

        if ($request->hasFile('image')) {
            if ($studio->image) {
                Storage::disk('public')->delete('studios/' . $studio->image);
            }
            $imagePath = $request->file('image')->store('studios', 'public');
            $data['image'] = basename($imagePath);
        }

        $studio->update($data);

        return redirect()->route('admin.studios')
            ->with('success', 'Студия успешно обновлена!');
    }

    /**
     * Удаление студии (Use Case: Удаление студии — extend)
     */
    public function deleteStudio($id)
    {
        $studio = Studio::findOrFail($id);

        if ($studio->image) {
            Storage::disk('public')->delete('studios/' . $studio->image);
        }

        $studio->delete();

        return redirect()->route('admin.studios')
            ->with('success', 'Студия удалена!');
    }
}