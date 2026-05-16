<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semestres extends Model
{
    use HasFactory;

    protected $table = 'semestres';
    protected $guarded = ['created_at', 'updated_at'];
    

    public function curso()
    {
        return $this->belongsTo(Cursos::class); // Asegúrate de devolver la relación
    }

    public function materias()
    {
        return $this->hasMany(Materias::class, 'semestre_id');
    }
    
}
