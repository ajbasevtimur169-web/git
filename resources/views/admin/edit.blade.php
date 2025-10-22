@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-gray-800 p-6 rounded border border-red-500">
    <h1 class="text-2xl font-bold mb-4">Редактировать пользователя: {{ $user->name }}</h1>

    <form action="{{ route('admin.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium mb-1">Имя</label>
            <input type="text" name="name" id="name"
                   value="{{ old('name', $user->name) }}"
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:border-red-500">
            @error('name')
                <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" id="email"
                   value="{{ old('email', $user->email) }}"
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:border-red-500">
            @error('email')
                <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium mb-1">Новый пароль (опционально)</label>
            <input type="password" name="password" id="password"
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:border-red-500">
            @error('password')
                <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Подтвердить пароль</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:border-red-500">
        </div>

        <div class="mb-4">
            <label for="role" class="block text-sm font-medium mb-1">Роль</label>
            <select name="role" id="role" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:border-red-500">
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Пользователь</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Администратор</option>
            </select>
        </div>

        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
            Сохранить изменения
        </button>
    </form>
</div>
@endsection
