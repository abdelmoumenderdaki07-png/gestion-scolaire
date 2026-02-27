<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;
use App\Models\Teacher;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matieres = Matiere::with('teachers')->withCount('students')->get();
        return view('matieres.index', compact('matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = Teacher::all();
        return view('matieres.create', compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'coefficient' => 'required',
            'teachers' => 'nullable|array',
            'teachers.*' => 'exists:teachers,id',
        ]);
        $matiere = Matiere::create($request->except('teachers'));
        if ($request->has('teachers')) {
            $matiere->teachers()->attach($request->teachers);
        }
        return redirect()->route('matieres.index')->with('success', 'Matiere created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Matiere $matiere)
    {
        $matiere->load('teachers');
        return view('matieres.show', compact('matiere'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matiere $matiere)
    {
        $teachers = Teacher::all();
        return view('matieres.edit', compact('matiere', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matiere $matiere)
    {
        $request->validate([
            'nom' => 'required',
            'coefficient' => 'required',
            'teachers' => 'nullable|array',
            'teachers.*' => 'exists:teachers,id',
        ]);
        $matiere->update($request->except('teachers'));
        $matiere->teachers()->sync($request->input('teachers', []));
        return redirect()->route('matieres.index')->with('success', 'Matiere updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matiere $matiere)
    {
        $matiere->delete();
        return redirect()->route('matieres.index')->with('success', 'Matiere deleted successfully');
    }
}
