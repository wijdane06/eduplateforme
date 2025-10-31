<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Liste de tous les cours
    public function index()
    {
        $courses = Course::where('status', 'published')->get();
        return view('courses.index', compact('courses'));
    }

    // Afficher un cours
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Créer un cours (teacher)
    public function create()
    {
        if (Auth::user()->role !== 'teacher') {
            return redirect()->route('courses.index')->with('error', 'Non autorisé');
        }

        return view('courses.create');
    }

    // Enregistrer un cours
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'teacher') {
            return redirect()->route('courses.index')->with('error', 'Non autorisé');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Course::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'teacher_id' => Auth::id(),
            'status' => 'draft',
        ]);

        return redirect()->route('my-courses')->with('success', 'Cours créé!');
    }

    // Mes cours (teacher)
    public function myCourses()
    {
        $courses = Course::where('teacher_id', Auth::id())->get();
        return view('courses.my-courses', compact('courses'));
    }

    // Modifier un cours
    public function edit(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return redirect()->route('my-courses')->with('error', 'Non autorisé');
        }

        return view('courses.edit', compact('course'));
    }

    // Mettre à jour un cours
    public function update(Request $request, Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return redirect()->route('my-courses')->with('error', 'Non autorisé');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $course->update($validated);

        return redirect()->route('my-courses')->with('success', 'Cours modifié!');
    }

    // Supprimer un cours
    public function destroy(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) {
            return redirect()->route('my-courses')->with('error', 'Non autorisé');
        }

        $course->delete();

        return redirect()->route('my-courses')->with('success', 'Cours supprimé!');
    }
}