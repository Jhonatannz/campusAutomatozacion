<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class HorariosTest extends DuskTestCase
{
    public function testHorarioRegistro()
    {
        $this->browse(function (Browser $browser) {
            $browser ->loginAs(User::find(4)) // Inicia sesión con el usuario actual
               ->visit('/schedule') // Visita el menú principal
               ->assertPathIs( path: '/schedule')
               // ->click('@btn-horarios')  
                ->waitForText('Nuevo registro')
                ->waitForLink('Nuevo registro', 5)  // Espera hasta 5 segundos
                ->click('@btn-nuevo-registro')
                ->assertPathIs( path: '/schedule/create') 
                ->select('tipo_horario','Diurno')
                ->select('dia_semana','Lunes')
                ->select('materia_id','Ecuaciones')
                ->screenshot('horarios')
              ;
        });
    }

    public function testHorariotEdit()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::find(4))
                ->visit('/schedule')
                //->click('@btn-docentes')
                ->assertPathIs('/schedule')
                ->waitForText('Editar')           // Asegura que el enlace esté visible
                ->click('@btn-editar-horario')             // O usa ->click('@btn-editar-curso') si agregas el atributo Dusk
                ->assertPathIs('/schedule/3/edit')  // Ajusta según el ID dinámico del curso
                ->assertSee('Editar este registro')       // Verifica contenido de la página
                ->screenshot('editar_horario')     // Toma una captura de pantalla
                ->select('tipo_horario','Diurno')
                ->select('dia_semana','Lunes')
                ->select('materia_id','Ecuaciones')
                //->click( '@btn-crear')
              ;
        });
    }
}
