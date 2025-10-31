@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg p-10">
        <h2 class="text-3xl font-bold mb-8 text-gray-800 text-center">Inscription</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Nom</label>
                <input type="text" name="name" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Mot de passe</label>
                <input type="password" name="password" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Rôle</label>
                <select name="role" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="">-- Sélectionnez un rôle --</option>
                    <option value="student">Étudiant</option>
                    <option value="teacher">Enseignant</option>
                </select>
                @error('role')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg">
                S'inscrire
            </button>

            <p class="text-center mt-4 text-gray-600">
                Vous avez déjà un compte? 
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-bold">Connectez-vous</a>
            </p>
        </form>
    </div>
@endsection