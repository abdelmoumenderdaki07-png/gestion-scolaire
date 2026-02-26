<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classe;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('classe');
        $classes = Classe::all();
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
        return view('students.create',compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'  => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer',
        ]);
        Student::create($request->all());
        return redirect()->route('students.index')->with('success','Student created successfully.'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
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
        ]);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success','Student updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Student::destroy($student->id);
        
        $etudiant = Student::findOrFail($student->id);
        $etudiant->delete();
        return redirect()->route('students.index')->with('success','Student deleted successfully');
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
}
