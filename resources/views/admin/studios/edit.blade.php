@extends('layouts.app')

@section('title', 'Редактировать студию')

@push('styles')
<style>
    .admin-form-page { max-width: 700px; margin: 0 auto; padding: 40px 20px; }
    .admin-form-page__title { font-size: 32px; color: #363636; margin-bottom: 30px; text-align: center; }
    .admin-form {
        background-color: #363636; border: 1px solid black;
        border-radius: 15px; padding: 30px;
    }
    .admin-form__group { margin-bottom: 20px; }
    .admin-form__label { display: block; color: white; font-size: 16px; margin-bottom: 8px; }
    .admin-form__input,
    .admin-form__textarea {
        width: 100%; padding: 12px 15px;
        border: 1px solid black; border-radius: 15px;
        background-color: white; color: black;
        font-size: 16px; font-family: 'IstokWeb-Regular', sans-serif;
        outline: none;
    }
    .admin-form__input:focus,
    .admin-form__textarea:focus { border-color: #DE0000; }
    .admin-form__textarea { resize: vertical; min-height: 80px; }
    .admin-form__error { color: #DE0000; font-size: 14px; margin-top: 5px; }
    .admin-form__hint { color: #aaa; font-size: 13px; margin-top: 5px; }
    .admin-form__row {
        display: grid; grid-template-columns: 1fr 1fr; gap: 15px;
    }
    .admin-form__actions { display: flex; gap: 15px; margin-top: 25px; }
    .admin-form__btn {
        padding: 12px 30px; border-radius: 15px;
        border: 1px solid black; font-size: 16px;
        font-family: 'IstokWeb-Regular', sans-serif;
        cursor: pointer; text-decoration: none; display: inline-block;
        text-align: center; transition: all 0.2s ease;
    }
    .admin-form__btn--primary { background-color: #DE0000; color: white; }
    .admin-form__btn--primary:hover { background-color: #b80000; }
    .admin-form__btn--secondary { background-color: #555; color: white; }
    .admin-form__btn--secondary:hover { background-color: #666; }
    .admin-form__preview {
        margin-top: 10px; max-width: 200px;
        border-radius: 10px; border: 1px solid black;
    }

    @media (max-width: 600px) {
        .admin-form__row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="admin-form-page">
    <h1 class="admin-form-page__title">Редактировать студию</h1>

    <form class="admin-form" action="{{ route('admin.studios.update', $studio->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="admin-form__group">
            <label class="admin-form__label">Название студии *</label>
            <input type="text" name="name" class="admin-form__input" value="{{ old('name', $studio->name) }}" required>
            @error('name')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Адрес *</label>
            <input type="text" name="address" class="admin-form__input" value="{{ old('address', $studio->address) }}" required>
            @error('address')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Телефон</label>
            <input type="text" name="phone" class="admin-form__input" value="{{ old('phone', $studio->phone) }}">
            @error('phone')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">График работы *</label>
            <input type="text" name="work_hours" class="admin-form__input" value="{{ old('work_hours', $studio->work_hours) }}" required>
            @error('work_hours')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__row">
            <div class="admin-form__group">
                <label class="admin-form__label">Широта (lat) *</label>
                <input type="number" name="lat" class="admin-form__input" value="{{ old('lat', $studio->lat) }}" step="0.0000001" required>
                @error('lat')<div class="admin-form__error">{{ $message }}</div>@enderror
            </div>
            <div class="admin-form__group">
                <label class="admin-form__label">Долгота (lng) *</label>
                <input type="number" name="lng" class="admin-form__input" value="{{ old('lng', $studio->lng) }}" step="0.0000001" required>
                @error('lng')<div class="admin-form__error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Описание</label>
            <textarea name="description" class="admin-form__textarea">{{ old('description', $studio->description) }}</textarea>
            @error('description')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Изображение</label>
            <input type="file" name="image" class="admin-form__input" accept="image/*">
            <div class="admin-form__hint">Оставьте пустым, чтобы не менять.</div>
            @if($studio->image)
                <img src="{{ asset('img/' . $studio->image) }}" alt="Текущее изображение" class="admin-form__preview">
            @endif
            @error('image')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__actions">
            <button type="submit" class="admin-form__btn admin-form__btn--primary">Сохранить изменения</button>
            <a href="{{ route('admin.studios') }}" class="admin-form__btn admin-form__btn--secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection