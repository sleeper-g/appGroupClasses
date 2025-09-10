@extends('layouts.app')

@section('title', 'Список групп')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Список групп</h1>

        <a href="{{ route('groups.create') }}"
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Создать группу
        </a>
    </div>

    <ul class="space-y-4">
        @foreach($groups as $group)
            <li class="p-4 bg-gray-100 rounded shadow hover:bg-gray-200 transition">
                <a href="{{ route('groups.show', $group) }}"
                   class="text-lg text-blue-700 font-semibold hover:underline">
                    {{ $group->title }}
                </a>
                <p class="text-sm text-gray-600">Дата начала: {{ $group->start_from }}</p>
            </li>
        @endforeach
    </ul>
@endsection
