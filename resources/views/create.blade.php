@extends('layouts.app')

@section('title','Create Task')

@section('styles')
    <style>
        .error-message{
            color: red;
            font-size: 0.8rem;
        }
    </style>
@endsection

@section('content')
    <div class="max-w-3xl mx-auto mt-8 p-6 bg-white shadow-md rounded-md">
        <h2 class="text-2xl font-semibold mb-6">Create Task</h2>

        <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block font-medium mb-1">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
                       class="w-full border border-gray-400 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('title')
                <p class="error-message mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block font-medium mb-1">Description</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full border border-gray-400 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                @error('description')
                <p class="error-message mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="long_description" class="block font-medium mb-1">Long Description</label>
                <textarea name="long_description" id="long_description" rows="6"
                          class="w-full border border-gray-400 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('long_description') }}</textarea>
                @error('long_description')
                <p class="error-message mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded transition">
                    Create Task
                </button>
            </div>
        </form>
    </div>
@endsection
