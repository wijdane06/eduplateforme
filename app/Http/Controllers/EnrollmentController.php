<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    // S'inscrire à un cours
    public function enroll(Course $course)
    {
        if (Auth::user()->role !== 'student') {
            return redirect()->route('courses.index')->with('error', 'Seuls les étudiants peuvent s\'inscrire');
        }

        // Vérifier si déjà inscrit
        $exists = Enrollment::where('student_id', Auth::id())
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            return redirect()->route('courses.show', $course)->with('error', 'Vous êtes déjà inscrit');
        }

        Enrollment::create([
            'student_id' => Auth::id(),
            'course_id' => $course->id,
        ]);

        return redirect()->route('courses.show', $course)->with('success', 'Vous êtes inscrit!');
    }

    // Se désinscrire
    public function unenroll(Course $course)
    {
        Enrollment::where('student_id', Auth::id())
            ->where('course_id', $course->id)
            ->delete();

        return redirect()->route('courses.index')->with('success', 'Vous vous êtes désinscrit');
    }

    // Mes cours (student)
    public function myCourses()
    {
        $enrollments = Auth::user()->enrolledCourses;
        return view('courses.my-student-courses', compact('enrollments'));
    }
}