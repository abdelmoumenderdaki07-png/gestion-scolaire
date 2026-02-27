<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = [
        'nom',
        'coefficient',
    ];

    public function students(){
        return $this->belongsToMany(Student::class, 'student_matiere')->withPivot('note');
    }

    public function teachers(){
        return $this->belongsToMany(Teacher::class, 'matiere_teacher', 'matiere_id', 'teacher_id')->withTimestamps();
    }
}
