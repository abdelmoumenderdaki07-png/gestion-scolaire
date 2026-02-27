<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\Matiere;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matieres = Matiere::all();
        return view('teachers.create', compact('matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:teachers,email',
            'specialite' => 'required',
            'matieres' => 'nullable|array',
            'matieres.*' => 'exists:matieres,id',
        ]);
        $teacher = Teacher::create($request->except('matieres'));
        if ($request->has('matieres')) {
            $teacher->matieres()->attach($request->matieres);
        }
        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        $teacher->load('matieres');
        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $matieres = Matiere::all();
        return view('teachers.edit', compact('teacher', 'matieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:teachers,email,'.$teacher->id,
            'specialite' => 'required',
            'matieres' => 'nullable|array',
            'matieres.*' => 'exists:matieres,id',
        ]);
        $teacher->update($request->except('matieres'));
        $teacher->matieres()->sync($request->input('matieres', []));
        
        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully');
    }
}
