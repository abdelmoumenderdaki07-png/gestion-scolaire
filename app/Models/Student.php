<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'age',
        'classe_id',
    ];

    protected $dates = [
        'deleted_at',
    ];

    public function classe(){
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function matieres(){
        return $this->belongsToMany(Matiere::class, 'student_matiere');
    }
}