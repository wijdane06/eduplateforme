@extends('layouts.app')

@section('title', 'Mes Cours')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="mb-10">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">📖 Mes Cours</h1>
            <p class="text-gray-600">Vos cours en progression</p>
        </div>

        @if($enrollments->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($enrollments as $course)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition">
                        <div class="bg-gradient-to-r from-green-500 to-green-700 h-32 flex items-center justify-center">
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

                            <div class="flex items-center justify-between mb-6">
                                <span class="text-sm text-gray-600">
                                    👥 {{ $course->students->count() }} étudiant(s)
                                </span>
                                <span class="text-sm text-green-600 font-bold">✅ Inscrit</span>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-center text-sm">
                                    Voir le cours
                                </a>
                                <form method="POST" action="{{ route('unenroll', $course) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Êtes-vous sûr?')" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 rounded-lg text-sm">
                                        Se désinscrire
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-lg p-10 text-center">
                <p class="text-gray-600 text-lg mb-6">Vous n'êtes inscrit à aucun cours</p>
                <a href="{{ route('courses.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg">
                    Découvrir les cours disponibles
                </a>
            </div>
        @endif
    </div>
@endsection