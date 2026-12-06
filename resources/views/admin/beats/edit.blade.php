@extends('layouts.app')

@section('title', 'Редактировать бит')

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
    .admin-form__input {
        width: 100%; padding: 12px 15px;
        border: 1px solid black; border-radius: 15px;
        background-color: white; color: black;
        font-size: 16px; font-family: 'IstokWeb-Regular', sans-serif;
        outline: none;
    }
    .admin-form__input:focus { border-color: #DE0000; }
    .admin-form__error { color: #DE0000; font-size: 14px; margin-top: 5px; }
    .admin-form__hint { color: #aaa; font-size: 13px; margin-top: 5px; }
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
</style>
@endpush

@section('content')
<div class="admin-form-page">
    <h1 class="admin-form-page__title">Редактировать бит</h1>

    <form class="admin-form" action="{{ route('admin.beats.update', $beat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="admin-form__group">
            <label class="admin-form__label">Название бита *</label>
            <input type="text" name="title" class="admin-form__input" value="{{ old('title', $beat->title) }}" required>
            @error('title')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Длительность *</label>
            <input type="text" name="duration" class="admin-form__input" value="{{ old('duration', $beat->duration) }}" required>
            @error('duration')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Темп (BPM) *</label>
            <input type="number" name="bpm" class="admin-form__input" value="{{ old('bpm', $beat->bpm) }}" min="50" max="300" required>
            @error('bpm')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Цена (₽) *</label>
            <input type="number" name="price" class="admin-form__input" value="{{ old('price', $beat->price) }}" min="0" step="1" required>
            @error('price')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Обложка</label>
            <input type="file" name="cover_image" class="admin-form__input" accept="image/*">
            <div class="admin-form__hint">Оставьте пустым, чтобы не менять. Максимум 2 МБ.</div>
            @if($beat->cover_image)
                <img src="{{ asset('img/' . $beat->cover_image) }}" alt="Текущая обложка" class="admin-form__preview">
            @endif
            @error('cover_image')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__group">
            <label class="admin-form__label">Теги (через запятую) *</label>
            <input type="text" name="tags" class="admin-form__input"
                   value="{{ old('tags', $beat->tags->pluck('name')->join(', ')) }}" required>
            @error('tags')<div class="admin-form__error">{{ $message }}</div>@enderror
        </div>

        <div class="admin-form__actions">
            <button type="submit" class="admin-form__btn admin-form__btn--primary">Сохранить изменения</button>
            <a href="{{ route('admin.beats') }}" class="admin-form__btn admin-form__btn--secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection