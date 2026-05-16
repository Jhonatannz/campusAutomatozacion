<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horarios extends Model
{
    use HasFactory;

    protected $table = 'horarios';
    protected $guarded = ['created_at','updated_at'];

    public function materia (){
        return $this->belongsTo(Materias::class);
    }


    //  public function horario (){
    //      return $this->belongsTo(Horarios::class);
    //  }
}
