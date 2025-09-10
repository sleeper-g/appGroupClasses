@extends('layouts.app')

@section('title', $group->title)

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold mb-1">{{ $group->title }}</h1>
    <p class="text-sm text-gray-600">Дата начала: {{ $group->start_from }}</p>
    <!-- <p class="text-sm text-gray-600">Активна: {{ $group->is_active ? 'Да' : 'Нет' }}</p> -->
    <form method="POST" action="{{ route('groups.toggleActive', $group) }}">
        @csrf
        @method('PATCH')
        <label class="inline-flex items-center space-x-2">
            <input type="checkbox" name="is_active" onchange="this.form.submit()" {{ $group->is_active ? 'checked' : '' }}
                class="form-checkbox h-5 w-5 text-blue-600">
            <span class="text-sm text-gray-700">Активна</span>
        </label>
    </form>

</div>

<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold">Студенты</h2>
    <a href="{{ route('students.create', $group) }}"
        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition text-sm">
        + Добавить студента
    </a>
</div>

@if ($students->isEmpty())
<p class="text-gray-500">В этой группе пока нет студентов.</p>
@else
<ul class="space-y-3">
    @foreach ($students as $student)
    <li class="bg-gray-50 p-3 rounded shadow hover:bg-gray-100 transition">
        <a href="{{ route('students.show', [$group, $student]) }}" class="text-blue-700 font-semibold hover:underline">
            {{ $student->surname }} {{ $student->name }}
        </a>
    </li>
    @endforeach
</ul>
@endif

<form method="POST" action="{{ route('groups.destroy', $group) }}"
    onsubmit="return confirm('Вы уверены, что хотите удалить эту группу?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition mt-4">
        🗑 Удалить группу
    </button>
</form>

<a href="{{ route('groups.index') }}" class="text-blue-500 hover:underline inline-block mt-6">← Назад к списку групп</a>

@endsection