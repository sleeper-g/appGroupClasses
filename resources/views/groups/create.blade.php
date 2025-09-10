@extends('layouts.app')

@section('title', 'Создание группы')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Создание новой группы</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('groups.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium">Название группы</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1"
                   required>
        </div>

        <div>
            <label class="block text-sm font-medium">Дата начала</label>
            <input type="date" name="start_from" value="{{ old('start_from') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1"
                   required>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active') ? 'checked' : '' }}>
            <label class="text-sm">Группа активна</label>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                Сохранить
            </button>

            <a href="{{ route('groups.index') }}" class="text-blue-500 hover:underline">← Назад</a>
        </div>
    </form>
@endsection
