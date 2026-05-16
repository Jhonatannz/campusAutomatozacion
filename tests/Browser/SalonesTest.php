<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SalonesTest extends DuskTestCase
{
    public function testSalonesRegistro()
    {
        $this->browse(function (Browser $browser) {
            $browser ->loginAs(User::find(4)) // Inicia sesión con el usuario actual
               ->visit('/classrooms') // Visita el menú principal
              //  ->click('@btn-salones')
                ->assertPathIs( path: '/classrooms')  
                ->waitForText('Nuevo registro')
                ->waitForLink('Nuevo registro', 5)  // Espera hasta 5 segundos
                ->click('@btn-nuevo-registro')
                ->assertPathIs( path: '/classrooms/create') 
                ->select('piso','2')
                ->type('salon', '104')
                ->select('tipo_salon','Sala')
                ->type('capacidad', '23')
                ->screenshot('salones')
                ->click( '@btn-crear')
              ;
        });
    }

    public function testSalonestEdit()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::find(4))
                ->visit('/classrooms')
                //->click('@btn-docentes')
                ->assertPathIs('/classrooms')
                ->waitForText('Editar')           // Asegura que el enlace esté visible
                ->click('@btn-editar-salon')             // O usa ->click('@btn-editar-curso') si agregas el atributo Dusk
                ->assertPathIs('/classrooms/1/edit')  // Ajusta según el ID dinámico del curso
                ->assertSee('Editar este salón')       // Verifica contenido de la página
                ->screenshot('editar_salon');     // Toma una captura de pantalla
        });
    }
}
