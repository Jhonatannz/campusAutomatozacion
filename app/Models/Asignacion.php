<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    use HasFactory;

    protected $table = 'asignacion';
    protected $guarded = ['created_at','updated_at'];

    public function salon (){
        $this->belongsTo(Salones::class);
    }

    public function docente (){
        $this->belongsTo(Docentes::class);
    }

    public function horarios (){
        $this->hasMany(Horarios::class,'horario_id');
    }
}
