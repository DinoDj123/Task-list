@extends('layouts.app')

@section('title', $task->title)

@section('content')
    <div class="max-w-3xl mx-auto mt-8 p-6 bg-white shadow-md rounded-md">
        <div class="mb-4 text-gray-700">
            <p class="mb-2"><strong>Description:</strong> {{ $task->description }}</p>

            @if($task->long_description)
                <p class="mb-2"><strong>Long Description:</strong> {{ $task->long_description }}</p>
            @endif

            <p class="text-sm text-gray-500">Created at: {{ $task->created_at->format('d M Y H:i') }}</p>
            <p class="text-sm text-gray-500">Last updated: {{ $task->updated_at->format('d M Y H:i') }}</p>
        </div>

        <a href="{{ route('tasks.edit', $task->id) }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
            Edit Task
        </a>
    </div>
@endsection
