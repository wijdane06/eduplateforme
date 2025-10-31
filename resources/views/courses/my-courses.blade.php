@extends('layouts.app')

@section('title', 'Mes Cours')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-gray-800 mb-2">📚 Mes Cours</h1>
                <p class="text-gray-600">Gérez vos cours</p>
            </div>
            <a href="{{ route('courses.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg">
                ➕ Nouveau Cours
            </a>
        </div>

        @if($courses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($courses as $course)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-24 flex items-center justify-center">
                            <span class="text-4xl">📖</span>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $course->title }}</h3>
                            
                            <p class="text-gray-600 text-sm mb-4">
                                {{ Str::limit($course->description, 80) }}
                            </p>

                            <div class="flex items-center justify-between mb-6">
                                <span class="text-sm text-gray-600">
                                    👥 {{ $course->students->count() }} étudiant(s)
                                </span>
                                <span class="px-3 py-1 rounded-full {{ $course->status === 'published' ? 'bg-green-500' : 'bg-gray-500' }} text-white text-sm font-bold">
                                    {{ $course->status === 'published' ? 'Publié' : 'Brouillon' }}
                                </span>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-center text-sm">
                                    Voir
                                </a>
                                <a href="{{ route('courses.edit', $course) }}" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-lg text-center text-sm">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('courses.destroy', $course) }}" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Êtes-vous sûr?')" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 rounded-lg text-sm">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-lg p-10 text-center">
                <p class="text-gray-600 text-lg mb-6">Vous n'avez pas encore créé de cours</p>
                <a href="{{ route('courses.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg">
                    Créer votre premier cours
                </a>
            </div>
        @endif
    </div>
@endsection