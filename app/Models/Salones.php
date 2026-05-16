<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salones extends Model
{
    use HasFactory;

    protected $table = 'salones';
    protected $guarded = ['created_at','updated_at'];

    public function asignaciones (){
        $this->hasMany(Asignaciones::class,'salon_id');
    }
}
