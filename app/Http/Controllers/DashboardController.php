<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Classe;
use App\Models\Teacher;
use App\Models\Matiere;

class DashboardController extends Controller
{
    public function dashboard(){
        $students = Student::count();
        $classes = Classe::count();
        $teachers = Teacher::count();
        $matieres = Matiere::count();
        // $moyenne_generale = DB::table('student_matiere')->whereNotNull('note')->avg('note');
        $moyenne_generale = DB::table('student_matiere')
            ->join('matieres', 'student_matiere.matiere_id', '=', 'matieres.id')
            ->whereNotNull('student_matiere.note')
            ->selectRaw('
                SUM(student_matiere.note * matieres.coefficient) 
                / SUM(matieres.coefficient) 
                as moyenne
            ')
            ->value('moyenne');
        // $bestClasse = DB::table('classes')
        //     ->join('students', 'classes.id', '=', 'students.classe_id')
        //     ->join('student_matiere', 'students.id', '=', 'student_matiere.student_id')
        //     ->whereNotNull('student_matiere.note')
        //     ->select(
        //         'classes.id',
        //         'classes.nom',
        //         DB::raw('AVG(student_matiere.note) as moyenne')
        //     )
        //     ->groupBy('classes.id', 'classes.nom')
        //     ->orderByDesc('moyenne')
        //     ->first();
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
        return view('dashboard',compact('students','classes','teachers','matieres','moyenne_generale','bestClasse'));
    }
    public function classement(){
        $etudiants = Student::all()->sortByDesc('moyenne')->values(); // sorted collection

        // Mark the top student
        if($etudiants->count() > 0) {
            $etudiants[0]->badge = 'Major';
        }

        // Add Admis / Ajourné badges
        foreach ($etudiants as $student) {
            if(!isset($student->badge)) {
                $student->badge = $student->moyenne >= 10 ? 'Admis' : 'Ajourné';
            }
        }

        return view('classement', compact('etudiants'));
    }
}
