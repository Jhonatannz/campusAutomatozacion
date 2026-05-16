<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DocentesTest extends DuskTestCase
{
    public function testDocentRegistro()
    {
        $this->browse(function (Browser $browser) {
            $browser ->loginAs(User::find(5)) // Inicia sesión con el usuario actual
                ->visit('/dashboard') // Visita el menú principal
                ->clickLink(link:'Docentes')
                ->assertPathIs( path: '/docent')  
                ->waitForText('Nuevo registro')
                ->waitForLink('Nuevo registro', 5)  // Espera hasta 5 segundos
                ->click('@btn-nuevo-registro')
                ->assertPathIs( path: '/docent/create') 
                ->type('nombres', 'David')
                ->type('apellidos', 'Zuluaga')
                ->type('identificacion', '1007472336')
                ->type('email', 'david@gmail.com')
                ->type('telefono', '3024547039')
                ->type('area_especializacion', 'Licenciado en ingles')
                ->click( '@btn-crear')
                ->screenshot('docentes')
              ;
        });
    }

    public function testDocentEdit()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::find(4))
                ->visit('/docent')
                //->click('@btn-docentes')
                ->assertPathIs('/docent')
                ->waitForText('Editar')           // Asegura que el enlace esté visible
                ->click('@btn-editar-docente')             // O usa ->click('@btn-editar-curso') si agregas el atributo Dusk
                ->assertPathIs('/docent/1/edit')  // Ajusta según el ID dinámico del curso
                ->assertSee('Editar este registro')       // Verifica contenido de la página
                ->screenshot('editar_docente')     // Toma una captura de pantalla
            ;
        });
    }
}
