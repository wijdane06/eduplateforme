@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg shadow-lg p-10 mb-10">
            <h1 class="text-4xl font-bold mb-2">Bienvenue, {{ Auth::user()->name }}!</h1>
            <p class="text-lg">Vous êtes connecté en tant que <strong>{{ Auth::user()->role === 'teacher' ? 'Enseignant' : 'Étudiant' }}</strong></p>
        </div>

        @if(Auth::user()->role === 'teacher')
            <!-- Statistiques Teacher -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-5xl mb-4">📚</div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ Auth::user()->courses->count() }}</h3>
                    <p class="text-gray-600">Cours créés</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-5xl mb-4">👥</div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">
                        @php
                            $total = 0;
                            foreach(Auth::user()->courses as $course) {
                                $total += $course->students->count();
                            }
                            echo $total;
                        @endphp
                    </h3>
                    <p class="text-gray-600">Étudiants inscrits</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-5xl mb-4">✅</div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ Auth::user()->courses->where('status', 'published')->count() }}</h3>
                    <p class="text-gray-600">Cours publiés</p>
                </div>
            </div>

            <!-- Mes Cours Récents -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Mes Cours Récents</h2>
                @if(Auth::user()->courses->count() > 0)
                    <div class="space-y-4">
                        @foreach(Auth::user()->courses->take(5) as $course)
                            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg border-l-4 border-blue-600">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">{{ $course->title }}</h3>
                                    <p class="text-gray-600">{{ $course->students->count() }} étudiant(s)</p>
                                </div>
                                <span class="px-4 py-2 rounded-lg {{ $course->status === 'published' ? 'bg-green-500' : 'bg-gray-500' }} text-white font-bold">
                                    {{ $course->status === 'published' ? 'Publié' : 'Brouillon' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600">Vous n'avez pas encore créé de cours.</p>
                    <a href="{{ route('courses.create') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                        Créer votre premier cours
                    </a>
                @endif
            </div>
        @else
            <!-- Statistiques Student -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-5xl mb-4">📖</div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ Auth::user()->enrolledCourses->count() }}</h3>
                    <p class="text-gray-600">Cours suivis</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-5xl mb-4">🎓</div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ \App\Models\Course::where('status', 'published')->count() }}</h3>
                    <p class="text-gray-600">Cours disponibles</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-5xl mb-4">⭐</div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ Auth::user()->enrolledCourses->count() }}</h3>
                    <p class="text-gray-600">En progression</p>
                </div>
            </div>

            <!-- Mes Cours Actuels -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Mes Cours Actuels</h2>
                @if(Auth::user()->enrolledCourses->count() > 0)
                    <div class="space-y-4">
                        @foreach(Auth::user()->enrolledCourses->take(5) as $course)
                            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg border-l-4 border-green-600">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">{{ $course->title }}</h3>
                                    <p class="text-gray-600">Par {{ $course->teacher->name }}</p>
                                </div>
                                <a href="{{ route('courses.show', $course) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                                    Voir →
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-600">Vous n'êtes inscrit à aucun cours.</p>
                    <a href="{{ route('courses.index') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                        Découvrir les cours
                    </a>
                @endif
            </div>
        @endif
    </div>
@endsection