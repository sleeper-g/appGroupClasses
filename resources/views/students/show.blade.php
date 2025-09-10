@extends('layouts.app')

@section('title', 'Студент: ' . $student->surname)

@section('content')
    <h1 class="text-2xl font-bold mb-4">Информация о студенте</h1>

    <div class="bg-gray-100 p-4 rounded shadow mb-4">
        <p class="text-lg font-semibold">{{ $student->surname }} {{ $student->name }}</p>
        <p class="text-sm text-gray-600">Группа:
            <a href="{{ route('groups.show', $group) }}" class="text-blue-600 hover:underline">
                {{ $group->title }}
            </a>
        </p>
        <p class="text-sm text-gray-600 mt-1">Создан: {{ $student->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <form method="POST" action="{{ route('groups.students.destroy', [$group, $student]) }}"
        onsubmit="return confirm('Удалить этого студента?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition mt-4">
            🗑 Удалить студента
        </button>
    </form>

    <a href="{{ route('groups.show', $group) }}" class="text-blue-500 hover:underline">← Назад к группе</a>
@endsection