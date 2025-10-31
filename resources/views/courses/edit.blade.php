@extends('layouts.app')

@section('title', 'Modifier le Cours')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-10">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Modifier le Cours</h1>

        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Titre du Cours</label>
                <input type="text" name="title" value="{{ $course->title }}" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                @error('title')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Description</label>
                <textarea name="description" rows="6" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ $course->description }}</textarea>
                @error('description')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 font-bold mb-3">Statut</label>
                <select name="status" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="draft" {{ $course->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
                    <option value="published" {{ $course->status === 'published' ? 'selected' : '' }}>Publié</option>
                </select>
                @error('status')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg">
                    Mettre à Jour
                </button>
                <a href="{{ route('my-courses') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 rounded-lg text-center">
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection