<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - E-Learning</title>
   <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg border-b-4 border-blue-600">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-blue-600">EduPlatform</a>
            
            <div class="flex gap-6 items-center">
                @auth
                    <a href="{{ route('courses.index') }}" class="text-gray-700 hover:text-blue-600 font-semibold">
                        Tous les Cours
                    </a>

                    @if(Auth::user()->role === 'teacher')
                        <a href="{{ route('my-courses') }}" class="text-gray-700 hover:text-blue-600 font-semibold">
                            Mes Cours
                        </a>
                        <a href="{{ route('courses.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg">
                            ➕ Créer un Cours
                        </a>
                    @elseif(Auth::user()->role === 'student')
                        <a href="{{ route('my-student-courses') }}" class="text-gray-700 hover:text-blue-600 font-semibold">
                            Mes Cours
                        </a>
                    @endif

                    <div class="flex items-center gap-4">
                        <span class="text-gray-700">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-semibold">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                        Inscription
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-10">
        <!-- Messages de succès/erreur -->
        @if ($message = Session::get('success'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                {{ $message }}
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
                {{ $message }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>