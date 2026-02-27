<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Classe;
use App\Models\Teacher;
use App\Models\Matiere;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // --- TEACHER dashboard ---
        if ($user->isTeacher()) {
            $teacher = $user->teacher; // linked via teacher_id FK
            $matieres = $teacher ? $teacher->matieres()->with('students')->get() : collect();
            return view('dashboard', compact('matieres'));
        }

        // --- STUDENT dashboard ---
        if ($user->isStudent()) {
            $student = $user->student; // linked via student_id FK
            $matieres = $student ? $student->matieres()->withPivot('note')->get() : collect();
            $moyenne   = $student ? $student->moyenne : null;
            return view('dashboard', compact('student', 'matieres', 'moyenne'));
        }

        // --- ADMIN dashboard (default) ---
        $students  = Student::count();
        $classes   = Classe::count();
        $teachers  = Teacher::count();
        $matieres  = Matiere::count();

        $moyenne_generale = DB::table('student_matiere')
            ->join('matieres', 'student_matiere.matiere_id', '=', 'matieres.id')
            ->whereNotNull('student_matiere.note')
            ->selectRaw('
                SUM(student_matiere.note * matieres.coefficient)
                / SUM(matieres.coefficient)
                as moyenne
            ')
            ->value('moyenne');

        $bestClasse = DB::table('classes')
            ->join('students', 'classes.id', '=', 'students.classe_id')
            ->join('student_matiere', 'students.id', '=', 'student_matiere.student_id')
            ->join('matieres', 'student_matiere.matiere_id', '=', 'matieres.id')
            ->whereNotNull('student_matiere.note')
            ->select(
                'classes.id',
                'classes.nom',
                DB::raw('
                    SUM(student_matiere.note * matieres.coefficient)
                    / SUM(matieres.coefficient)
                    as moyenne
                ')
            )
            ->groupBy('classes.id', 'classes.nom')
            ->orderByDesc('moyenne')
            ->first();

        return view('dashboard', compact(
            'students', 'classes', 'teachers', 'matieres',
            'moyenne_generale', 'bestClasse'
        ));
    }

    public function classement()
    {
        $etudiants = Student::all()->sortByDesc('moyenne')->values();

        if ($etudiants->count() > 0) {
            $etudiants[0]->badge = 'Major';
        }

        foreach ($etudiants as $student) {
            if (!isset($student->badge)) {
                $student->badge = $student->moyenne >= 10 ? 'Admis' : 'Ajourné';
            }
        }

        return view('classement', compact('etudiants'));
    }
}
