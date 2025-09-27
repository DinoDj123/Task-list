@extends('layouts.app')

@section('title','The list of tasks')

@section('content')
    <div class="space-y-3 pl-6">
        <a href="{{ route('tasks.create') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
            Create Task
        </a>
        @forelse($tasks as $task)
            <div>
                <a
                    href="{{ route('tasks.show', ['id' => $task->id]) }}"
                    class="text-lg text-gray-600 hover:text-cyan-600 hover:underline transition"
                >
                    {{ $loop->iteration }}. {{ $task->title }}
                </a>
            </div>
        @empty
            <div class="text-gray-500">There are no tasks!</div>
        @endforelse
    </div>
@endsection
