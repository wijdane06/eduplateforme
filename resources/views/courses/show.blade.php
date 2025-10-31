@extends('layouts.app')

@section('title', $course->title)

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-48 flex items-center justify-center">
                <span class="text-7xl">📖</span>
            </div>

            <div class="p-10">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ $course->title }}</h1>
                        <p class="text-gray-600 text-lg">Par <strong>{{ $course->teacher->name }}</strong></p>
                    </div>
                </div>

                <div class="border-t-2 pt-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">📝 Description</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $course->description }}</p>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg mb-8">
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-600">👥</p>
                            <p class="text-gray-600">{{ $course->students->count() }} Étudiant(s)</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-600">✅</p>
                            <p class="text-gray-600">{{ $course->status === 'published' ? 'Publié' : 'Brouillon' }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-600">📅</p>
                            <p class="text-gray-600">{{ $course->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex gap-4">
                    @auth
                        @if(Auth::user()->id === $course->teacher_id)
                            <a href="{{ route('courses.edit', $course) }}" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-6 rounded-lg text-center">
                                ✏️ Modifier
                            </a>
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Êtes-vous sûr?')" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        @elseif(Auth::user()->role === 'student')
                            @if(Auth::user()->enrolledCourses->contains($course))
                                <form method="POST" action="{{ route('unenroll', $course) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg">
                                        Se désinscrire
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('enroll', $course) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg">
                                        S'inscrire au cours
                                    </button>
                                </form>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg text-center">
                            Se connecter pour s'inscrire
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        @if($course->students->count() > 0 && Auth::user()?->id === $course->teacher_id)
            <div class="bg-white rounded-lg shadow-lg p-10">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">👥 Étudiants Inscrits</h2>
                <div class="space-y-4">
                    @foreach($course->students as $student)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-bold text-gray-800">{{ $student->name }}</p>
                                <p class="text-gray-600">{{ $student->email }}</p>
                            </div>
                            <p class="text-sm text-gray-600">Inscrit le {{ $student->pivot->created_at->format('d/m/Y') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection