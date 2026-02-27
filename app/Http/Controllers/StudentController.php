<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('classe');
        $classes = Classe::withCount('students')->get();
        if ($request->search){
            $query->where('nom','like','%'.$request->search.'%');
        }

        if ($request->sort){
            $query->orderBy($request->sort);
        }

        if ($request->class_id){
            $query->where('classe_id', $request->class_id);
        }
        
        // $etudiants=$query->paginate(5);
        $etudiants=$query->get();
        // $etudiants=$query->withTrashed()->get();
        return view('students.index', compact('etudiants','classes'));
    }

    public function admis(Request $request)
    {
        $query = Student::with('classe')->admis();
        $classes = Classe::withCount('students')->get();
        if ($request->search){
            $query->where('nom','like','%'.$request->search.'%');
        }

        if ($request->sort){
            $query->orderBy($request->sort);
        }

        if ($request->class_id){
            $query->where('classe_id', $request->class_id);
        }
        
        // $etudiants=$query->paginate(5);
        $etudiants=$query->get();
        // $etudiants=$query->withTrashed()->get();
        return view('students.index', compact('etudiants','classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classe::all();
        $matieres = Matiere::withCount('students')->get();
        return view('students.create',compact('classes', 'matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'      => 'required',
            'prenom'   => 'required',
            'email'    => 'required|email|unique:students,email|unique:users,email',
            'age'      => 'required|integer',
            'matieres' => 'required|array|min:1',
            'matieres.*' => 'exists:matieres,id',
        ]);
        $student = Student::create($request->except(['matieres', 'notes']));
        
        $syncData = [];
        if ($request->has('matieres')) {
            foreach ($request->matieres as $matiereId) {
                $syncData[$matiereId] = ['note' => $request->notes[$matiereId] ?? null];
            }
        }
        $student->matieres()->attach($syncData);

        // Auto-create a User account for the new student
        User::create([
            'name'       => $student->nom . ' ' . $student->prenom,
            'email'      => $student->email,
            'password'   => Hash::make($student->email),
            'role'       => 'student',
            'student_id' => $student->id,
        ]);

        return redirect()->route('students.index')->with('success', 'Student created successfully. Login: ' . $student->email . ' / password');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load('matieres');
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $student->load('matieres');
         $classes = Classe::all();
         $matieres = Matiere::all();
        return view('students.edit', compact('student', 'classes', 'matieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nom'  => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students,email,'.$student->id,
            'age' => 'required|integer',
            'matieres' => 'required|array|min:1',
            'matieres.*' => 'exists:matieres,id',
        ]);
        $student->update($request->except(['matieres', 'notes']));
        
        $syncData = [];
        if ($request->has('matieres')) {
            foreach ($request->matieres as $matiereId) {
                $syncData[$matiereId] = ['note' => $request->notes[$matiereId] ?? null];
            }
        }
        $student->matieres()->sync($syncData);
        return redirect()->route('students.index')->with('success','Student updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Also soft-delete the linked user account
        User::where('student_id', $student->id)->delete();

        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }

    public function showDeleted(){
        $etudiants = Student::onlyTrashed()->get();
        return view('students.showDeleted', compact('etudiants'));
    }

    public function restore($id){
        $etudiant = Student::withTrashed()->findOrFail($id);
        $etudiant->restore();
        return redirect()->route('students.index')->with('success','Student restored successfully');
    }

    public function releve($id)
    {
        $student = Student::withTrashed()->with(['classe', 'matieres'])->findOrFail($id);

        // Weighted average
        $totalCoef  = 0;
        $totalPoints = 0;
        foreach ($student->matieres as $m) {
            if ($m->pivot->note !== null) {
                $totalCoef   += $m->coefficient;
                $totalPoints += $m->pivot->note * $m->coefficient;
            }
        }
        $moyenne = $totalCoef > 0 ? round($totalPoints / $totalCoef, 2) : null;

        // Mention
        if ($moyenne === null)         $mention = 'Non évalué';
        elseif ($moyenne >= 16)        $mention = 'Très Bien';
        elseif ($moyenne >= 14)        $mention = 'Bien';
        elseif ($moyenne >= 12)        $mention = 'Assez Bien';
        elseif ($moyenne >= 10)        $mention = 'Passable';
        else                           $mention = 'Ajourné';

        return view('students.releve', compact('student', 'moyenne', 'mention'));
    }
}
