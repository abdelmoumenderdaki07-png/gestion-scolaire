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
        return $this->belongsToMany(Matiere::class, 'student_matiere')->withPivot('note');
    }

    public function moyenne(){
        $somme = 0;
        foreach ($this->matieres as $matiere) {
            $somme += $matiere->pivot->note;
        }
        return $somme / count($this->matieres);
    }
    

    public function scopeAdmis($query) 
    { 
        return $query->whereHas('matieres', function($q){ 
            $q->where('note','>=',10); 
        }); 
    }   

    public function getMoyenneAttribute()
    {
        $matieres = $this->matieres->whereNotNull('pivot.note');

        if ($matieres->count() === 0) {
            return 0;
        }

        $somme = 0;

        foreach ($matieres as $matiere) {
            $somme += $matiere->pivot->note;
        }

        return $somme / $matieres->count();
    }
}