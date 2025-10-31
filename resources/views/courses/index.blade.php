@extends('layouts.app')

@section('title', 'Tous les Cours')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="mb-10">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">📚 Tous les Cours</h1>
            <p class="text-gray-600 text-lg">Découvrez et inscrivez-vous à nos cours</p>
        </div>

        @if($courses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($courses as $course)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-32 flex items-center justify-center">
                            <span class="text-5xl">📖</span>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $course->title }}</h3>
                            
                            <p class="text-gray-600 text-sm mb-4">
                                Par <strong>{{ $course->teacher->name }}</strong>
                            </p>

                            <p class="text-gray-700 mb-4">
                                {{ Str::limit($course->description, 100) }}
                            </p>

                            <div class="flex items-center justify-between mb-4">
                                <span class="text-sm text-gray-600">
                                    👥 {{ $course->students->count() }} étudiant(s)
                                </span>
                            </div>

                            <a href="{{ route('courses.show', $course) }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg">
                                Voir le cours →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-lg p-10 text-center">
                <p class="text-gray-600 text-lg">Aucun cours disponible pour le moment</p>
            </div>
        @endif
    </div>
@endsection