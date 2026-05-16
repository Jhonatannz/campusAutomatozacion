<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cursos extends Model
{
    use HasFactory;

    protected $table = 'cursos';
    protected $fillable = ['nom_curso', 'estado'];

    public function semestres (){
        $this->hasMany(Semestres::class,'curso_id');
    }
}
