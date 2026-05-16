<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docentes extends Model
{
    use HasFactory;

    protected $table = 'docentes';
    protected $guarded = ['created_at','updated_at'];


    public function asignaciones (){
        $this->hasMany(Asignacion::class,'docente_id');
    }
}
