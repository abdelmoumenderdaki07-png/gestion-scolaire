<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    //
    protected $fillable = [
        'nom',
        'email',
        'specialite',
    ];

    public function matieres(){
        return $this->belongsToMany(Matiere::class, 'matiere_teacher', 'teacher_id', 'matiere_id')->withTimestamps();
    }
}
