@extends('layouts.app')

@section('title', 'Добавить студента')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Добавить студента в группу: {{ $group->title }}</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.store', $group) }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium">Фамилия</label>
            <input type="text" name="surname" value="{{ old('surname') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1"
                   required>
        </div>

        <div>
            <label class="block text-sm font-medium">Имя</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 mt-1"
                   required>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                Добавить
            </button>

            <a href="{{ route('groups.show', $group) }}" class="text-blue-500 hover:underline">← Назад к группе</a>
        </div>
    </form>
@endsection
