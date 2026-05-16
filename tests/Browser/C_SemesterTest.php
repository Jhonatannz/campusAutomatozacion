<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class C_SemestreTest extends DuskTestCase
{
    public function testSemestreRegistro()
    {
        $this->browse(function (Browser $browser) {
            $browser ->loginAs(User::find(4)) // Inicia sesión con el usuario actual
                ->visit('/semester') // Visita el menú principal
              //  ->click('@btn-semestres')
                ->assertPathIs( path: '/semester')  
                ->waitForText('Nuevo registro')
                ->waitForLink('Nuevo registro', 5)  // Espera hasta 5 segundos
                ->click('@btn-nuevo-registro')
                ->assertPathIs( path: '/semester/create') 
                ->select('num_semestre','10')
                ->select('curso_id','Arte')
                ->click( '@btn-crear')  // Presiona el botón "Crear"
                ->screenshot('semestres')
              ;
        });
    }

    public function testSalonestEdit()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::find(4))
                ->visit('/semester')
                //->click('@btn-docentes')
                ->assertPathIs('/semester')
                ->waitForText('Editar')           // Asegura que el enlace esté visible
                ->click('@btn-editar-semestre')             // O usa ->click('@btn-editar-curso') si agregas el atributo Dusk
                ->assertPathIs('/semester/2/edit')  // Ajusta según el ID dinámico del curso
                ->assertSee('Editar este registro')       // Verifica contenido de la página
                ->screenshot('editar_semestre');     // Toma una captura de pantalla
        });
    }
}
