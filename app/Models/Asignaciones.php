<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asignaciones extends Model
{
    use HasFactory;

    protected $table = 'asignaciones';
    protected $guarded = ['created_at','updated_at'];

    public function salon (){
        return $this->belongsTo(Salones::class);
    }

    public function docente (){
        return $this->belongsTo(Docentes::class);
    }

    public function horario (){
        return $this->belongsTo(Horarios::class);
    }
}
